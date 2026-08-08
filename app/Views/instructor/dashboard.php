<?php
/**
 * Instructor Dashboard
 * Reuses Student Dashboard components and styles to match design system.
 */

use App\Core\Auth;

$user     = $user     ?? Auth::user();
$stats    = $stats    ?? [];
$courses  = $courses  ?? [];
$students = $students ?? [];
$activity = $activity ?? [];
$upcoming = $upcoming ?? [];

$firstName = htmlspecialchars($user['first_name'] ?? 'Instructor');

$statColors = [
	'blue'   => ['bg' => '#dbeafe', 'color' => '#2563eb'],
	'green'  => ['bg' => '#d1fae5', 'color' => '#10b981'],
	'orange' => ['bg' => '#ffedd5', 'color' => '#ea580c'],
	'purple' => ['bg' => '#ede9fe', 'color' => '#7c3aed'],
];

$now     = new DateTime();
$hour    = (int) $now->format('G');
$greeting = match(true) {
	$hour < 12 => 'Good morning',
	$hour < 17 => 'Good afternoon',
	default    => 'Good evening',
};
?>

<!-- Welcome banner -->
<div class="dash-welcome-banner mb-4" data-aos="fade-down">
	<div class="dash-welcome-left">
		<h1 class="dash-welcome-heading">
			<?= $greeting ?>, <?= $firstName ?>! 👋
		</h1>
		<p class="dash-welcome-sub">
			You have <strong><?= count($courses) ?> published courses</strong>.
			Manage your content and engage your students from here.
		</p>
	</div>
	<div class="dash-welcome-actions">
		<a href="<?= BASE_URL ?>/instructor/create-course" class="btn btn-white">
			<i class="bi bi-plus-lg me-2"></i> New Course
		</a>
		<a href="<?= BASE_URL ?>/courses" class="btn btn-outline-light">
			<i class="bi bi-box-arrow-up-right me-2"></i> View Site
		</a>
	</div>
</div>

<!-- Stat cards -->
<div class="row g-3 mb-4">
	<?php foreach ($stats as $i => $stat):
		$clr = $statColors[$stat['color']] ?? $statColors['blue'];
	?>
		<div class="col-6 col-xl-3" data-aos="fade-up" data-aos-delay="<?= $i * 60 ?>">
			<div class="dash-stat-card">
				<div class="dash-stat-icon" style="background:<?= $clr['bg'] ?>;color:<?= $clr['color'] ?>;">
					<i class="bi <?= $stat['icon'] ?>"></i>
				</div>
				<div class="dash-stat-value">
					<?= number_format((int)$stat['value']) ?>
				</div>
				<div class="dash-stat-label"><?= $stat['label'] ?></div>
				<div class="dash-stat-change"><?= $stat['change'] ?></div>
			</div>
		</div>
	<?php endforeach; ?>
</div>

<!-- Main content: Courses + Activity -->
<div class="row g-4 mb-4">

	<div class="col-lg-8" data-aos="fade-up">
		<div class="dash-card">
			<div class="dash-card-header">
				<h5 class="dash-card-title"><i class="bi bi-collection-play-fill text-primary me-2"></i> My Courses</h5>
				<a href="<?= BASE_URL ?>/instructor/courses" class="dash-card-link">Manage Courses <i class="bi bi-arrow-right ms-1"></i></a>
			</div>
			<div class="dash-card-body">
				<?php if (empty($courses)): ?>
					<div class="empty-state py-4 text-center">
						<div class="empty-state-icon"><i class="bi bi-collection-play"></i></div>
						<h4>No courses yet</h4>
						<p>Create your first course to get started with teaching on Blackburn.</p>
						<a href="<?= BASE_URL ?>/instructor/create-course" class="btn btn-primary btn-sm">Create Course</a>
					</div>
				<?php else: ?>
					<?php foreach ($courses as $i => $course): ?>
						<div class="course-progress-item <?= $i < count($courses) - 1 ? 'mb-4' : '' ?>">
							<div class="course-progress-thumb" style="background:<?= $course['color'] ?>22;">
								<i class="bi <?= $course['icon'] ?>" style="color:<?= $course['color'] ?>;font-size:1.4rem;"></i>
							</div>
							<div class="course-progress-body">
								<div class="d-flex justify-content-between align-items-start mb-1">
									<div>
										<div class="course-progress-title"><?= htmlspecialchars($course['title']) ?></div>
										<div class="course-progress-cat"><?= htmlspecialchars($course['category']) ?></div>
									</div>
									<span class="course-progress-pct" style="color:<?= $course['color'] ?>;">Published</span>
								</div>
								<div class="d-flex justify-content-between align-items-center mt-2">
									<span class="text-muted" style="font-size:.78rem;">Students: <?= $course['students'] ?></span>
									<a href="<?= BASE_URL ?>/instructor/courses" class="btn btn-sm" style="background:<?= $course['color'] ?>15;color:<?= $course['color'] ?>;border-radius:8px;padding:4px 12px;font-size:.78rem;font-weight:700;">Manage</a>
								</div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

	<div class="col-lg-4" data-aos="fade-up" data-aos-delay="80">
		<div class="dash-card h-100">
			<div class="dash-card-header">
				<h5 class="dash-card-title"><i class="bi bi-activity text-primary me-2"></i> Recent Activity</h5>
			</div>
			<div class="dash-card-body">
				<?php if (empty($activity)): ?>
					<div class="text-center py-4 text-muted" style="font-size:.88rem;">
						<i class="bi bi-activity fs-2 d-block mb-2 opacity-50"></i>
						No recent activity
					</div>
				<?php else: ?>
					<?php foreach ($activity as $act): ?>
						<div class="activity-item">
							<div class="activity-icon" style="background:<?= $act['color'] ?>18;color:<?= $act['color'] ?>;"><i class="bi <?= $act['icon'] ?>"></i></div>
							<div class="activity-body">
								<div class="activity-text"><?= $act['text'] ?></div>
								<div class="activity-time"><i class="bi bi-clock me-1"></i><?= $act['time'] ?></div>
							</div>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</div>

</div>

<!-- Quick actions -->
<div class="row g-4">
	<div class="col-lg-4" data-aos="fade-up">
		<div class="dash-card">
			<div class="dash-card-header"><h5 class="dash-card-title"><i class="bi bi-lightning-fill text-warning me-2"></i> Quick Actions</h5></div>
			<div class="dash-card-body">
				<?php
				$actions = [
					['icon' => 'bi-collection-play-fill', 'color' => '#2563eb', 'label' => 'Create Course',   'url' => BASE_URL . '/instructor/create-course'],
					['icon' => 'bi-people-fill',           'color' => '#10b981', 'label' => 'Students',        'url' => BASE_URL . '/instructor/students'],
					['icon' => 'bi-bar-chart-fill',        'color' => '#f59e0b', 'label' => 'Analytics',       'url' => BASE_URL . '/instructor/dashboard'],
					['icon' => 'bi-person-circle',        'color' => '#06b6d4', 'label' => 'Edit Profile',     'url' => BASE_URL . '/instructor/profile'],
				];
				foreach ($actions as $action): ?>
					<a href="<?= $action['url'] ?>" class="quick-action-btn">
						<div class="quick-action-icon" style="background:<?= $action['color'] ?>15;color:<?= $action['color'] ?>;"><i class="bi <?= $action['icon'] ?>"></i></div>
						<span><?= $action['label'] ?></span>
						<i class="bi bi-chevron-right ms-auto" style="font-size:.75rem;color:#cbd5e1;"></i>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<?php
