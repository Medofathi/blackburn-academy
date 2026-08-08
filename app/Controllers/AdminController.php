<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AdminMiddleware;
use App\Models\Category;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;

class AdminController extends Controller
{
    /** Guard — admin only */
    private function guard(): void
    {
        AdminMiddleware::handle();
    }

    /* ── Demo stats (replace with real DB queries once wired) ── */

    private function overviewStats(): array
    {
        try {
            $userModel       = new User();
            $courseModel     = new \App\Models\Course();
            $enrollmentModel = new Enrollment();

            return [
                'total_users'      => $userModel->countActiveUsers(),
                'students'         => $userModel->countStudentsActive(),
                'instructors'      => $userModel->countInstructorsActive(),
                'admins'           => $userModel->countAdminsActive(),
                'total_courses'    => $courseModel->count(),
                'published_courses'=> $courseModel->countByStatus('published'),
                'draft_courses'    => $courseModel->countByStatus('draft'),
                'archived_courses' => $courseModel->countByStatus('archived'),
                'enrollments'      => $enrollmentModel->count(),
                'revenue'          => 0,
            ];
        } catch (\Throwable) {
            return [
                'total_users'      => 0,
                'students'         => 0,
                'instructors'      => 0,
                'admins'           => 0,
                'total_courses'    => 0,
                'published_courses'=> 0,
                'draft_courses'    => 0,
                'archived_courses' => 0,
                'enrollments'      => 0,
                'revenue'          => 0,
            ];
        }
    }
 
    private function recentStudents(): array
    {
        try {
            return (new User())->recentStudents(5);
        } catch (\Throwable) {
            return [];
        }
    }

    /* ── Pages ──────────────────────────────────────────────── */

    public function dashboard(): void
    {
        $this->guard();

        $stats = $this->overviewStats();

        $this->view('admin/dashboard', [
            'title'             => 'Admin Dashboard',
            'layout'            => 'admin-layout',
            'page'              => 'dashboard',
            'stats'             => $stats,
            'recentStudents'    => $this->recentStudents(),
            'latestCourses'     => (new \App\Models\Course())->latestAll(5),
            'latestInstructors' => (new User())->latestByRole(2, 5),
            'latestEnrollments' => (new Enrollment())->latest(5),
        ]);
    }

    public function users(): void
    {
        $this->guard();

        try {
            /* Exclude soft-deleted users from normal view */
            $userModel = new User();
            $users = $userModel->query(
                "SELECT * FROM users WHERE deleted_at IS NULL ORDER BY created_at DESC"
            )->fetchAll();
        } catch (\Throwable) {
            $users = [];
        }

        $this->view('admin/users', [
            'title'  => 'All Users',
            'layout' => 'admin-layout',
            'page'   => 'users',
            'users'  => $users,
        ]);
    }

    public function deleteUser(): void
    {
        $this->guard();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            Session::flash('error', 'Invalid user ID.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        if ($id === Auth::id()) {
            Session::flash('error', 'You cannot delete your own account while signed in.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        /* Use soft delete instead of permanent delete */
        $userModel = new User();
        $deleted   = $userModel->softDelete($id);

        if ($deleted) {
            Session::flash('success', 'User has been moved to recycle bin.');
        } else {
            Session::flash('error', 'Failed to delete user.');
        }

        $this->redirect(BASE_URL . '/admin/users');
    }

    /* ── Recycle Bin / Soft Deleted Users ──────────────────– */

    public function recycleBin(): void
    {
        $this->guard();

        try {
            $userModel = new User();
            $deletedUsers = $userModel->onlyTrashed();
        } catch (\Throwable) {
            $deletedUsers = [];
        }

        $this->view('admin/recycle-bin', [
            'title'  => 'Recycle Bin',
            'layout' => 'admin-layout',
            'page'   => 'recycle-bin',
            'users'  => $deletedUsers,
        ]);
    }

    public function restoreUser(): void
    {
        $this->guard();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            Session::flash('error', 'Invalid user ID.');
            $this->redirect(BASE_URL . '/admin/recycle-bin');
            return;
        }

        $userModel = new User();
        if ($userModel->restore($id)) {
            Session::flash('success', 'User has been restored.');
        } else {
            Session::flash('error', 'Failed to restore user.');
        }

        $this->redirect(BASE_URL . '/admin/recycle-bin');
    }

    public function permanentlyDeleteUser(): void
    {
        $this->guard();

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $confirm = isset($_POST['confirm']) ? (string) $_POST['confirm'] : '';

        if ($id <= 0 || $confirm !== 'PERMANENTLY DELETE') {
            Session::flash('error', 'Invalid request.');
            $this->redirect(BASE_URL . '/admin/recycle-bin');
            return;
        }

        $userModel = new User();
        if ($userModel->permanentlyDelete($id)) {
            Session::flash('success', 'User has been permanently deleted.');
        } else {
            Session::flash('error', 'Failed to permanently delete user.');
        }

        $this->redirect(BASE_URL . '/admin/recycle-bin');
    }
 
    public function storeUser(): void
    {
        $this->guard();

        // Verify CSRF token
        if (!Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $email     = trim($_POST['email']     ?? '');
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name']  ?? '');
        $roleId    = isset($_POST['role_id']) ? (int) $_POST['role_id'] : 3;
        $password  = trim($_POST['password']   ?? '');

        $errors = [];
        if ($email === '')     $errors[] = 'Email is required.';
        if ($firstName === '') $errors[] = 'First name is required.';
        if ($password === '')  $errors[] = 'Password is required.';
        if (!in_array($roleId, [1, 2, 3], true)) {
            $errors[] = 'Invalid role.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $userModel = new User();

        /* Check if email already exists */
        if ($userModel->findByEmail($email)) {
            Session::flash('error', 'Email already exists.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $username = $this->generateUsername($firstName, $lastName, $email);

        $created = $userModel->create([
            'email'      => $email,
            'username'   => $username,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'role_id'    => $roleId,
            'password'   => password_hash($password, PASSWORD_BCRYPT),
            'status'     => 'active',
        ]);

        if ($created) {
            Session::flash('success', 'User created successfully.');
        } else {
            Session::flash('error', 'Failed to create user.');
        }

        $this->redirect(BASE_URL . '/admin/users');
    }

    public function updateUser(): void
    {
        $this->guard();

        // Verify CSRF token
        if (!Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $userId    = isset($_POST['id']) ? (int) $_POST['id'] : 0;
        $email     = trim($_POST['email']     ?? '');
        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name']  ?? '');
        $roleId    = isset($_POST['role_id']) ? (int) $_POST['role_id'] : 3;
        $status    = in_array($_POST['status'] ?? 'active', ['active', 'inactive', 'banned'], true) ? $_POST['status'] : 'active';

        $errors = [];
        if ($userId <= 0)      $errors[] = 'Invalid user ID.';
        if ($email === '')     $errors[] = 'Email is required.';
        if ($firstName === '') $errors[] = 'First name is required.';
        if (!in_array($roleId, [1, 2, 3], true)) {
            $errors[] = 'Invalid role.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $userModel = new User();
        $user = $userModel->find($userId);

        if (!$user) {
            Session::flash('error', 'User not found.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        /* Check if email already exists (exclude current user) */
        $existingEmail = $userModel->findByEmail($email);
        if ($existingEmail && $existingEmail['id'] != $userId) {
            Session::flash('error', 'Email already exists for another user.');
            $this->redirect(BASE_URL . '/admin/users');
            return;
        }

        $updated = $userModel->update($userId, [
            'email'      => $email,
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'role_id'    => $roleId,
            'status'     => $status,
        ]);

        if ($updated) {
            Session::flash('success', 'User updated successfully.');
        } else {
            Session::flash('error', 'Failed to update user.');
        }

        $this->redirect(BASE_URL . '/admin/users');
    }

    private function generateUsername(string $firstName, string $lastName, string $email): string
    {
        $base = strtolower(preg_replace('/[^a-z0-9]+/', '', trim($firstName . $lastName)));

        if ($base === '') {
            $base = strtolower(preg_replace('/[^a-z0-9]+/', '', strstr($email, '@', true) ?: 'user'));
        }

        $username = $base ?: 'user';
        $userModel = new User();
        $counter = 1;

        while ($userModel->findByUsername($username)) {
            $username = $base . $counter++;
        }

        return $username;
    }
 
    public function students(): void
    {
        $this->guard();

        try {
            $students = (new User())->students();
        } catch (\Throwable) {
            $students = [];
        }

        $this->view('admin/students', [
            'title'    => 'Students',
            'layout'   => 'admin-layout',
            'page'     => 'students',
            'students' => $students,
        ]);
    }

    public function instructors(): void
    {
        $this->guard();

        try {
            $instructors = (new User())->instructors();
        } catch (\Throwable) {
            $instructors = [];
        }

        $this->view('admin/instructors', [
            'title'       => 'Instructors',
            'layout'      => 'admin-layout',
            'page'        => 'instructors',
            'instructors' => $instructors,
        ]);
    }

    public function courses(): void
    {
        $this->guard();

        try {
            $courses = (new Course())->allForAdministration();
        } catch (\Throwable) {
            $courses = [];
        }

        try {
            $categories = (new Category())->all();
        } catch (\Throwable) {
            $categories = [];
        }

        try {
            $instructors = (new User())->instructors();
        } catch (\Throwable) {
            $instructors = [];
        }

        $this->view('admin/courses', [
            'title'       => 'Course Management',
            'layout'      => 'admin-layout',
            'page'        => 'courses',
            'courses'     => $courses,
            'categories'  => $categories,
            'instructors' => $instructors,
        ]);
    }

    public function editCourse(): void
    {
        $this->guard();

        $courseId = isset($_GET['course']) ? (int) $_GET['course'] : 0;
        if ($courseId <= 0) {
            Session::flash('error', 'Invalid course selected.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $courseModel = new Course();
        $course = $courseModel->find($courseId);
        if (!$course) {
            Session::flash('error', 'Course not found.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        try {
            $categories  = (new Category())->all();
            $instructors = (new User())->instructors();
        } catch (\Throwable) {
            $categories  = [];
            $instructors = [];
        }

        $this->view('admin/edit-course', [
            'title'       => 'Edit Course',
            'layout'      => 'admin-layout',
            'page'        => 'courses',
            'course'      => $course,
            'categories'  => $categories,
            'instructors' => $instructors,
        ]);
    }

    public function updateCourse(): void
    {
        $this->guard();

        if (!Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $courseId      = isset($_POST['course_id']) ? (int) $_POST['course_id'] : 0;
        $title         = trim($_POST['title']       ?? '');
        $description   = trim($_POST['description'] ?? '');
        $subtitle      = trim($_POST['subtitle']    ?? '');
        $level         = trim($_POST['level']       ?? '');
        $language      = trim($_POST['language']    ?? 'English');
        $status        = $_POST['status']          ?? 'draft';
        $price         = isset($_POST['price'])    ? (float)$_POST['price'] : 0.00;
        $discountPrice = (isset($_POST['discount_price']) && $_POST['discount_price'] !== '')
                         ? (float) $_POST['discount_price'] : null;

        $rawCategory   = $_POST['category']     ?? '';
        $categoryId    = (is_numeric($rawCategory) && (int)$rawCategory > 0) ? (int)$rawCategory : null;
        $rawInstructor = $_POST['instructor']   ?? '';
        $instructorId  = (is_numeric($rawInstructor) && (int)$rawInstructor > 0) ? (int)$rawInstructor : null;

        $errors = [];
        if ($courseId <= 0) {
            $errors[] = 'Invalid course selected.';
        }
        if ($title === '') {
            $errors[] = 'Course title is required.';
        }
        if ($description === '') {
            $errors[] = 'Course description is required.';
        }
        if ($categoryId === null) {
            $errors[] = 'Please select a valid category.';
        }

        $courseModel = new Course();
        $course = $courseModel->find($courseId);
        if (!$course) {
            $errors[] = 'Course not found.';
        }

        if ($instructorId === null) {
            $instructorId = (int)($course['instructor_id'] ?? Auth::id());
        }

        $thumbnailName = $course['thumbnail'] ?? null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['thumbnail'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Thumbnail upload failed.';
            } else {
                $allowed = ['image/jpeg','image/png','image/webp'];
                $finfo   = finfo_open(FILEINFO_MIME_TYPE);
                $mime    = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, $allowed, true)) {
                    $errors[] = 'Thumbnail must be JPG, PNG or WEBP.';
                } else {
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $thumbnailName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $destDir = BASE_PATH . '/public/assets/uploads/courses';
                    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                    if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $thumbnailName)) {
                        $errors[] = 'Could not save thumbnail.';
                        $thumbnailName = $course['thumbnail'] ?? null;
                    }
                }
            }
        }

        if (!empty($errors)) {
            Session::oldInput($_POST);
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/admin/courses/edit?course=' . $courseId);
            return;
        }

        $data = [
            'title'          => $title,
            'description'    => $description ?: null,
            'category_id'    => $categoryId,
            'instructor_id'  => $instructorId,
            'price'          => $price,
            'status'         => in_array($status, ['draft','published','archived'], true) ? $status : 'draft',
            'subtitle'       => $subtitle ?: null,
            'thumbnail'      => $thumbnailName,
            'level'          => $level ?: null,
            'language'       => $language ?: 'English',
            'discount_price' => $discountPrice,
        ];

        $updated = $courseModel->update($courseId, array_filter($data, fn($v) => $v !== null || $v === 0 || $v === ''));
        if ($updated) {
            Session::flash('success', 'Course updated successfully.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        Session::flash('error', 'Unable to update the course.');
        $this->redirect(BASE_URL . '/admin/courses/edit?course=' . $courseId);
    }

    public function storeCourse(): void
    {
        $this->guard();

        if (!Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $title         = trim($_POST['title']       ?? '');
        $description   = trim($_POST['description'] ?? '');
        $subtitle      = trim($_POST['subtitle']    ?? '');
        $level         = trim($_POST['level']       ?? '');
        $language      = trim($_POST['language']    ?? 'English');
        $status        = $_POST['status']          ?? 'draft';
        $price         = isset($_POST['price'])    ? (float)$_POST['price'] : 0.00;
        $discountPrice = (isset($_POST['discount_price']) && $_POST['discount_price'] !== '')
                         ? (float) $_POST['discount_price'] : null;

        $rawCategory   = $_POST['category'] ?? '';
        $categoryId    = (is_numeric($rawCategory) && (int)$rawCategory > 0) ? (int)$rawCategory : null;
        $rawInstructor = $_POST['instructor'] ?? '';
        $instructorId  = (is_numeric($rawInstructor) && (int)$rawInstructor > 0) ? (int)$rawInstructor : Auth::id();

        $errors = [];
        if ($title === '') {
            $errors[] = 'Course title is required.';
        }
        if ($description === '') {
            $errors[] = 'Course description is required.';
        }
        if ($categoryId === null) {
            $errors[] = 'Please select a valid category.';
        }

        $thumbnailName = null;
        if (!empty($_FILES['thumbnail']) && $_FILES['thumbnail']['error'] !== UPLOAD_ERR_NO_FILE) {
            $file = $_FILES['thumbnail'];
            if ($file['error'] !== UPLOAD_ERR_OK) {
                $errors[] = 'Thumbnail upload failed.';
            } else {
                $allowed = ['image/jpeg','image/png','image/webp'];
                $finfo   = finfo_open(FILEINFO_MIME_TYPE);
                $mime    = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                if (!in_array($mime, $allowed, true)) {
                    $errors[] = 'Thumbnail must be JPG, PNG or WEBP.';
                } else {
                    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                    $thumbnailName = time() . '_' . bin2hex(random_bytes(6)) . '.' . $ext;
                    $destDir = BASE_PATH . '/public/assets/uploads/courses';
                    if (!is_dir($destDir)) mkdir($destDir, 0755, true);
                    if (!move_uploaded_file($file['tmp_name'], $destDir . '/' . $thumbnailName)) {
                        $errors[] = 'Could not save thumbnail.';
                        $thumbnailName = null;
                    }
                }
            }
        }

        if (!empty($errors)) {
            Session::oldInput($_POST);
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-'));
        $baseSlug = $slug;
        $idx = 1;
        $courseModel = new Course();
        while ($courseModel->findBySlug($slug)) {
            $slug = $baseSlug . '-' . $idx++;
        }

        $data = [
            'title'         => $title,
            'slug'          => $slug,
            'description'   => $description ?: null,
            'category_id'   => $categoryId,
            'instructor_id' => $instructorId,
            'price'         => $price,
            'status'        => in_array($status, ['draft','published','archived'], true) ? $status : 'draft',
        ];

        $extra = array_filter([
            'subtitle'       => $subtitle ?: null,
            'thumbnail'      => $thumbnailName,
            'level'          => $level ?: null,
            'language'       => $language ?: 'English',
            'discount_price' => $discountPrice,
        ], fn($v) => $v !== null);

        try {
            $created = $courseModel->create(array_merge($data, $extra));
        } catch (\Throwable) {
            $created = false;
        }

        if ($created) {
            Session::clearOld();
            Session::flash('success', 'Course "' . htmlspecialchars($title) . '" created successfully.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        Session::flash('error', 'Failed to save the course. Please try again.');
        $this->redirect(BASE_URL . '/admin/courses');
    }

    public function deleteCourse(): void
    {
        $this->guard();

        if (!Session::verifyCsrf($_POST['_csrf'] ?? '')) {
            Session::flash('error', 'Invalid CSRF token.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

        if ($id <= 0) {
            Session::flash('error', 'Invalid course ID.');
            $this->redirect(BASE_URL . '/admin/courses');
            return;
        }

        $courseModel = new Course();
        $deleted     = $courseModel->delete($id);

        if ($deleted) {
            Session::flash('success', 'Course deleted successfully.');
        } else {
            Session::flash('error', 'Unable to delete the course.');
        }

        $this->redirect(BASE_URL . '/admin/courses');
    }

    public function categories(): void
    {
        $this->guard();

        try {
            $catModel   = new \App\Models\Category();
            $categories = $catModel->withCourseCounts();
        } catch (\Throwable) {
            $categories = [];
        }

        $this->view('admin/categories', [
            'title'      => 'Categories',
            'layout'     => 'admin-layout',
            'page'       => 'categories',
            'categories' => $categories,
        ]);
    }

    public function storeCategory(): void
    {
        $this->guard();

        $name        = trim($_POST['name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            Session::flash('error', 'Category name is required.');
            $this->redirect(BASE_URL . '/admin/categories');
            return;
        }

        /* Generate unique slug */
        $slug     = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name), '-'));
        $catModel = new \App\Models\Category();
        $baseSlug = $slug;
        $i        = 1;
        while ($catModel->findBySlug($slug)) {
            $slug = $baseSlug . '-' . $i++;
        }

        $created = $catModel->create([
            'name'        => $name,
            'slug'        => $slug,
            'description' => $description ?: null,
        ]);

        if ($created) {
            Session::flash('success', 'Category "' . htmlspecialchars($name) . '" created successfully.');
        } else {
            Session::flash('error', 'Failed to create category.');
        }

        $this->redirect(BASE_URL . '/admin/categories');
    }

    public function deleteCategory(): void
    {
        $this->guard();

        $id = isset($_POST['id']) ? (int)$_POST['id'] : 0;

        if ($id > 0) {
            $catModel = new \App\Models\Category();
            $deleted  = $catModel->delete($id);

            if ($deleted) {
                Session::flash('success', 'Category deleted.');
            } else {
                Session::flash('error', 'Failed to delete category.');
            }
        } else {
            Session::flash('error', 'Invalid category ID.');
        }

        $this->redirect(BASE_URL . '/admin/categories');
    }

    public function reports(): void
    {
        $this->guard();

        $this->view('admin/reports', [
            'title'  => 'Reports',
            'layout' => 'admin-layout',
            'page'   => 'reports',
        ]);
    }

    public function settings(): void
    {
        $this->guard();

        $this->view('admin/settings', [
            'title'  => 'Website Settings',
            'layout' => 'admin-layout',
            'page'   => 'settings',
        ]);
    }

    public function saveSettings(): void
    {
        $this->guard();
        Session::flash('success', 'Settings saved successfully.');
        $this->redirect(BASE_URL . '/admin/settings');
    }

    public function profile(): void
    {
        $this->guard();

        $this->view('admin/profile', [
            'title'  => 'Admin Profile',
            'layout' => 'admin-layout',
            'page'   => 'profile',
            'user'   => Auth::user(),
        ]);
    }

    public function updateProfile(): void
    {
        $this->guard();

        $userModel = new User();
        $user      = Auth::user();
        $userId    = $user['id'] ?? 0;

        $firstName = trim($_POST['first_name'] ?? '');
        $lastName  = trim($_POST['last_name'] ?? '');
        $email     = trim($_POST['email'] ?? '');

        $errors = [];
        if ($firstName === '') {
            $errors[] = 'First name is required.';
        }
        if ($email === '') {
            $errors[] = 'Email is required.';
        }

        if (!empty($errors)) {
            Session::flash('error', implode(' ', $errors));
            $this->redirect(BASE_URL . '/admin/profile');
            return;
        }

        $existing = $userModel->findByEmail($email);
        if ($existing && (int) $existing['id'] !== $userId) {
            Session::flash('error', 'Email is already registered to another account.');
            $this->redirect(BASE_URL . '/admin/profile');
            return;
        }

        $updated = $userModel->update($userId, [
            'first_name' => $firstName,
            'last_name'  => $lastName,
            'email'      => $email,
        ]);

        if ($updated) {
            Session::set('auth', [
                'id'         => $userId,
                'role_id'    => $user['role_id'],
                'first_name' => $firstName,
                'last_name'  => $lastName,
                'email'      => $email,
            ]);
            Session::flash('success', 'Profile updated successfully.');
        } else {
            Session::flash('error', 'Failed to update profile.');
        }

        $this->redirect(BASE_URL . '/admin/profile');
    }
}
