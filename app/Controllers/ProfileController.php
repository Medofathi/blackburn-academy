<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Core\Session;
use App\Middleware\AuthMiddleware;
use App\Models\User;

/**
 * ProfileController
 * -----------------
 * Shared across all roles (admin, instructor, student).
 * Handles:
 *   GET  /profile            → redirect to role dashboard profile page
 *   GET  /account-settings   → show account settings form
 *   POST /account-settings   → process changes (password, email, username, delete)
 */
class ProfileController extends Controller
{
    private function guard(): void
    {
        AuthMiddleware::handle();
    }

    /**
     * /profile → redirect to the correct role-specific profile page
     */
    public function redirect(): void
    {
        $this->guard();

        $url = match (Auth::role()) {
            1       => BASE_URL . '/admin/profile',
            2       => BASE_URL . '/instructor/profile',
            default => BASE_URL . '/student/profile',
        };

        $this->redirect($url);
    }

    /**
     * GET /account-settings
     */
    public function showAccountSettings(): void
    {
        $this->guard();

        /* Determine which layout to use based on role */
        $layout = match (Auth::role()) {
            1       => 'admin-layout',
            2       => 'instructor-layout',
            default => 'student-layout',
        };

        $this->view('profile/account-settings', [
            'title'  => 'Account Settings',
            'layout' => $layout,
            'page'   => 'account-settings',
            'user'   => Auth::user(),
        ]);
    }

    /**
     * POST /account-settings
     * Handles: change_password | change_email | change_username | delete_account | 
     *          update_timezone | update_language | toggle_2fa
     */
    public function updateAccountSettings(): void
    {
        $this->guard();

        $action = $this->request->post('action', '');

        match ($action) {
            'change_password'     => $this->handlePasswordChange(),
            'change_email'        => $this->handleEmailChange(),
            'change_username'     => $this->handleUsernameChange(),
            'delete_account'      => $this->handleDeleteAccount(),
            'update_timezone'     => $this->handleUpdateTimezone(),
            'update_language'     => $this->handleUpdateLanguage(),
            'enable_2fa'          => $this->handleEnableTwoFactor(),
            'disable_2fa'         => $this->handleDisableTwoFactor(),
            'logout_all_devices'  => $this->handleLogoutAllDevices(),
            default               => $this->redirectBack(),
        };
    }

    /* ── Private handlers ───────────────────────────────────── */

    private function handlePasswordChange(): void
    {
        $current = $this->request->post('current_password', '');
        $new     = $this->request->post('new_password', '');
        $confirm = $this->request->post('confirm_password', '');

        if (empty($current) || empty($new) || empty($confirm)) {
            Session::flash('error', 'All password fields are required.');
            $this->redirectBack();
            return;
        }

        if (strlen($new) < 8) {
            Session::flash('error', 'New password must be at least 8 characters.');
            $this->redirectBack();
            return;
        }

        if ($new !== $confirm) {
            Session::flash('error', 'New passwords do not match.');
            $this->redirectBack();
            return;
        }

        /* Verify current password against DB */
        $userModel = new User();
        $user      = $userModel->find((int) Auth::id());

        if (!$user || !password_verify($current, $user['password'])) {
            Session::flash('error', 'Current password is incorrect.');
            $this->redirectBack();
            return;
        }

        /* This now updates both password and last_password_change */
        $userModel->changePassword((int) Auth::id(), $new);
        Session::flash('success', 'Password updated successfully.');
        $this->redirectBack();
    }

    private function handleEmailChange(): void
    {
        $email    = strtolower(trim($this->request->post('new_email', '')));
        $password = $this->request->post('confirm_password_email', '');

        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Session::flash('error', 'Please enter a valid email address.');
            $this->redirectBack();
            return;
        }

        $userModel = new User();

        /* Verify password before allowing email change */
        $user = $userModel->find((int) Auth::id());
        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Password confirmation is incorrect.');
            $this->redirectBack();
            return;
        }

        /* Check email not already taken */
        $existing = $userModel->findByEmail($email);
        if ($existing && (int)$existing['id'] !== (int) Auth::id()) {
            Session::flash('error', 'That email address is already in use.');
            $this->redirectBack();
            return;
        }

        $userModel->update((int) Auth::id(), ['email' => $email]);

        /* Re-login to refresh session with new email */
        $updated = $userModel->find((int) Auth::id());
        Auth::login($updated);

        Session::flash('success', 'Email address updated successfully.');
        $this->redirectBack();
    }

    private function handleUsernameChange(): void
    {
        $username = strtolower(trim($this->request->post('new_username', '')));

        if (empty($username) || strlen($username) < 3) {
            Session::flash('error', 'Username must be at least 3 characters.');
            $this->redirectBack();
            return;
        }

        if (!preg_match('/^[a-z0-9_]+$/', $username)) {
            Session::flash('error', 'Username may only contain letters, numbers and underscores.');
            $this->redirectBack();
            return;
        }

        $userModel = new User();
        $existing  = $userModel->findByUsername($username);

        if ($existing && (int)$existing['id'] !== (int) Auth::id()) {
            Session::flash('error', 'That username is already taken.');
            $this->redirectBack();
            return;
        }

        $userModel->update((int) Auth::id(), ['username' => $username]);
        Session::flash('success', 'Username updated successfully.');
        $this->redirectBack();
    }

    private function handleDeleteAccount(): void
    {
        $password = $this->request->post('delete_password', '');
        $confirm  = $this->request->post('delete_confirm', '');

        if ($confirm !== 'DELETE') {
            Session::flash('error', 'Type DELETE to confirm account deletion.');
            $this->redirectBack();
            return;
        }

        $userModel = new User();
        $user      = $userModel->find((int) Auth::id());

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Password is incorrect. Account not deleted.');
            $this->redirectBack();
            return;
        }

        $id = (int) Auth::id();

        /* Logout before deleting */
        Auth::logout();
        Session::destroy();

        /* Delete user from DB */
        $userModel->delete($id);

        Session::flash('success', 'Your account has been permanently deleted.');
        $this->redirect(BASE_URL . '/');
    }

    private function redirectBack(): void
    {
        $this->redirect(BASE_URL . '/account-settings');
    }

    /* ── Timezone & Language ────────────────────────────────── */

    private function handleUpdateTimezone(): void
    {
        $timezone = $this->request->post('timezone', 'UTC');

        if (empty($timezone)) {
            Session::flash('error', 'Please select a valid timezone.');
            $this->redirectBack();
            return;
        }

        /* Validate timezone */
        if (!in_array($timezone, \DateTimeZone::listIdentifiers())) {
            Session::flash('error', 'Invalid timezone selected.');
            $this->redirectBack();
            return;
        }

        $userModel = new User();
        if ($userModel->updateTimezone((int) Auth::id(), $timezone)) {
            Auth::setTimezone($timezone);
            Session::flash('success', 'Timezone updated successfully.');
        } else {
            Session::flash('error', 'Failed to update timezone.');
        }

        $this->redirectBack();
    }

    private function handleUpdateLanguage(): void
    {
        $language = $this->request->post('language', 'en');
        
        $validLanguages = ['en', 'ar', 'sw'];

        if (!in_array($language, $validLanguages)) {
            Session::flash('error', 'Invalid language selected.');
            $this->redirectBack();
            return;
        }

        $userModel = new User();
        if ($userModel->updatePreferredLanguage((int) Auth::id(), $language)) {
            Auth::setLanguage($language);
            Session::flash('success', 'Language preference updated successfully.');
        } else {
            Session::flash('error', 'Failed to update language preference.');
        }

        $this->redirectBack();
    }

    /* ── Two-Factor Authentication ──────────────────────────── */

    private function handleEnableTwoFactor(): void
    {
        $password = $this->request->post('confirm_password_2fa', '');

        $userModel = new User();
        $user = $userModel->find((int) Auth::id());

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Password confirmation is incorrect.');
            $this->redirectBack();
            return;
        }

        if ($userModel->enableTwoFactor((int) Auth::id())) {
            Session::flash('success', 'Two-Factor Authentication has been enabled. You will be prompted on next login.');
        } else {
            Session::flash('error', 'Failed to enable Two-Factor Authentication.');
        }

        $this->redirectBack();
    }

    private function handleDisableTwoFactor(): void
    {
        $password = $this->request->post('confirm_password_disable_2fa', '');

        $userModel = new User();
        $user = $userModel->find((int) Auth::id());

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Password confirmation is incorrect.');
            $this->redirectBack();
            return;
        }

        if ($userModel->disableTwoFactor((int) Auth::id())) {
            Session::flash('success', 'Two-Factor Authentication has been disabled.');
        } else {
            Session::flash('error', 'Failed to disable Two-Factor Authentication.');
        }

        $this->redirectBack();
    }

    /* ── Remember Me Devices ────────────────────────────────── */

    private function handleLogoutAllDevices(): void
    {
        $password = $this->request->post('confirm_password_logout_devices', '');

        $userModel = new User();
        $user = $userModel->find((int) Auth::id());

        if (!$user || !password_verify($password, $user['password'])) {
            Session::flash('error', 'Password confirmation is incorrect.');
            $this->redirectBack();
            return;
        }

        if ($userModel->clearRememberToken((int) Auth::id())) {
            \App\Core\Auth::clearRememberCookie();
            Session::flash('success', 'You have been logged out from all remembered devices.');
        } else {
            Session::flash('error', 'Failed to logout from all devices.');
        }

        $this->redirectBack();
    }
}
