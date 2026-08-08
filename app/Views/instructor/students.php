<?php
/**
 * Instructor: My Students
 */

$students = $students ?? [];

function studentName(array $student): string {
    return htmlspecialchars(trim(($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')));
}

function studentCourse(array $student): string {
    return htmlspecialchars($student['course_title'] ?? '—');
}
?>

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3" data-aos="fade-down">
    <div>
        <h2 class="ins-page-title">My Students</h2>
        <p class="ins-page-sub"><?= count($students) ?> student<?= count($students) !== 1 ? 's' : '' ?> enrolled in your courses</p>
    </div>
    <a href="<?= BASE_URL ?>/instructor/courses" class="btn btn-sm" style="background:rgba(255,255,255,.08);color:#fff;border:1px solid rgba(255,255,255,.15);border-radius:9px;">
        <i class="bi bi-arrow-left me-1"></i> Back to Courses
    </a>
</div>

<div class="ins-card" data-aos="fade-up">
    <div class="ins-card-body p-0">
        <?php if (empty($students)): ?>
            <div class="text-center py-5" style="color:#8b949e;">
                <i class="bi bi-people fs-1 d-block mb-3 opacity-50"></i>
                <h4>No students found</h4>
                <p class="mb-0">Once students enroll in your courses, they will appear here.</p>
            </div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="ins-table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Status</th>
                            <th class="text-end">Joined</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($students as $student): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="ins-course-thumb" style="width:42px;height:42px;background:rgba(16,185,129,.12);color:#10b981;font-size:.95rem;">
                                            <?= strtoupper(substr($student['first_name'] ?? 'S', 0, 1)) ?>
                                        </div>
                                        <div>
                                            <div class="ins-course-title"><?= studentName($student) ?></div>
                                            <div class="text-muted" style="font-size:.78rem;">@<?= htmlspecialchars($student['username'] ?? '') ?></div>
                                        </div>
                                    </div>
                                </td>
                                <td style="color:#8b949e;font-size:.85rem;"><?= htmlspecialchars($student['email'] ?? '—') ?></td>
                                <td style="color:#8b949e;font-size:.85rem;"><?= studentCourse($student) ?></td>
                                <td>
                                    <span class="ins-status-badge ins-status-<?= htmlspecialchars($student['status'] ?? 'active') ?>">
                                        <?= ucfirst(htmlspecialchars($student['status'] ?? 'active')) ?>
                                    </span>
                                </td>
                                <td class="text-end" style="color:#8b949e;font-size:.85rem;">
                                    <?= !empty($student['created_at']) ? date('M d, Y', strtotime($student['created_at'])) : '—' ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
.ins-page-title { font-family:'Poppins',sans-serif; font-size:1.5rem; font-weight:800; color:#f0f6fc; margin:0 0 2px; }
.ins-page-sub { color:#8b949e; font-size:.85rem; margin:0; }
.ins-table { width:100%; border-collapse:collapse; }
.ins-table thead th { padding:12px 16px; text-align:left; font-size:.75rem; letter-spacing:.04em; text-transform:uppercase; color:#8b949e; border-bottom:1px solid #30363d; }
.ins-table tbody td { padding:14px 16px; color:#c9d1d9; border-bottom:1px solid #21262d; vertical-align:middle; }
.ins-table tbody tr:hover td { background:rgba(255,255,255,.02); }
.ins-status-badge { display:inline-block; padding:4px 10px; border-radius:999px; font-size:.72rem; font-weight:700; text-transform:capitalize; }
.ins-status-active { background:rgba(16,185,129,.15); color:#34d399; }
.ins-status-pending { background:rgba(245,158,11,.15); color:#f59e0b; }
.ins-status-inactive { background:rgba(148,163,184,.15); color:#94a3b8; }
</style>
