<?php
/**
 * ---------------------------------------------------------------
 * Blackburn Business Academy — Student Notifications
 * ---------------------------------------------------------------
 */

use App\Core\Auth;

$user = $user ?? Auth::user();

$notifications = [
    [
        'id'      => 1,
        'type'    => 'success',
        'icon'    => 'bi-award-fill',
        'color'   => '#f59e0b',
        'bg'      => '#fef3c7',
        'title'   => 'Certificate Earned!',
        'message' => 'Congratulations! You have earned a certificate in <strong>Accounting Fundamentals</strong>. Download it from your certificates page.',
        'time'    => '2 hours ago',
        'read'    => false,
    ],
    [
        'id'      => 2,
        'type'    => 'info',
        'icon'    => 'bi-play-circle-fill',
        'color'   => '#2563eb',
        'bg'      => '#dbeafe',
        'title'   => 'New Lesson Available',
        'message' => 'A new lesson <strong>Cash Flow Statements</strong> has been added to your course Accounting Fundamentals.',
        'time'    => '5 hours ago',
        'read'    => false,
    ],
    [
        'id'      => 3,
        'type'    => 'success',
        'icon'    => 'bi-check-circle-fill',
        'color'   => '#10b981',
        'bg'      => '#d1fae5',
        'title'   => 'Quiz Passed',
        'message' => 'You passed the <strong>Marketing Basics Quiz</strong> with a score of 92%. Well done!',
        'time'    => '2 days ago',
        'read'    => true,
    ],
    [
        'id'      => 4,
        'type'    => 'info',
        'icon'    => 'bi-megaphone-fill',
        'color'   => '#7c3aed',
        'bg'      => '#ede9fe',
        'title'   => 'New Course Available',
        'message' => '<strong>AI for Business — Advanced</strong> is now available. Enrol today at an early-bird price.',
        'time'    => '3 days ago',
        'read'    => true,
    ],
    [
        'id'      => 5,
        'type'    => 'warning',
        'icon'    => 'bi-clock-fill',
        'color'   => '#ea580c',
        'bg'      => '#ffedd5',
        'title'   => 'Assignment Reminder',
        'message' => 'Your assignment <strong>Business Plan Draft</strong> is due in 3 days. Don\'t forget to submit.',
        'time'    => '4 days ago',
        'read'    => true,
    ],
    [
        'id'      => 6,
        'type'    => 'info',
        'icon'    => 'bi-person-fill',
        'color'   => '#06b6d4',
        'bg'      => '#cffafe',
        'title'   => 'Instructor Message',
        'message' => '<strong>Tim Blackburn</strong> left feedback on your recent assignment. View it in the assignments section.',
        'time'    => '5 days ago',
        'read'    => true,
    ],
];

$unreadCount = count(array_filter($notifications, fn($n) => !$n['read']));
?>

<!-- ── Header ──────────────────────────────────────────────── -->
<div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3"
     data-aos="fade-down">
    <div>
        <h2 class="fw-bold mb-1" style="font-family:'Poppins',sans-serif;color:#0f172a;">
            Notifications
        </h2>
        <p class="text-muted mb-0" style="font-size:.9rem;">
            <?= $unreadCount ?> unread notification<?= $unreadCount !== 1 ? 's' : '' ?>
        </p>
    </div>
    <button class="btn btn-outline-primary btn-sm" onclick="markAllRead()">
        <i class="bi bi-check2-all me-1"></i> Mark All as Read
    </button>
</div>

<!-- ── Filter tabs ─────────────────────────────────────────── -->
<div class="tab-nav mb-4" data-aos="fade-up">
    <button class="tab-btn active" onclick="filterNotifs('all', this)">
        All <span class="notif-count-badge"><?= count($notifications) ?></span>
    </button>
    <button class="tab-btn" onclick="filterNotifs('unread', this)">
        Unread <span class="notif-count-badge notif-count-badge--primary"><?= $unreadCount ?></span>
    </button>
    <button class="tab-btn" onclick="filterNotifs('read', this)">
        Read
    </button>
</div>

<!-- ── Notifications list ──────────────────────────────────── -->
<div class="dash-card" data-aos="fade-up" id="notifList">

    <?php foreach ($notifications as $notif): ?>

        <div class="notif-item <?= !$notif['read'] ? 'notif-item--unread' : '' ?>"
             data-read="<?= $notif['read'] ? 'true' : 'false' ?>"
             id="notif-<?= $notif['id'] ?>">

            <!-- Icon -->
            <div class="notif-icon"
                 style="background:<?= $notif['bg'] ?>;color:<?= $notif['color'] ?>;">
                <i class="bi <?= $notif['icon'] ?>"></i>
            </div>

            <!-- Content -->
            <div class="notif-content">
                <div class="notif-title">
                    <?= $notif['title'] ?>
                    <?php if (!$notif['read']): ?>
                        <span class="notif-unread-dot"></span>
                    <?php endif; ?>
                </div>
                <div class="notif-message"><?= $notif['message'] ?></div>
                <div class="notif-time">
                    <i class="bi bi-clock me-1"></i><?= $notif['time'] ?>
                </div>
            </div>

            <!-- Actions -->
            <div class="notif-actions">
                <?php if (!$notif['read']): ?>
                    <button class="notif-action-btn"
                            onclick="markRead(<?= $notif['id'] ?>)"
                            title="Mark as read">
                        <i class="bi bi-check2"></i>
                    </button>
                <?php endif; ?>
                <button class="notif-action-btn notif-action-btn--delete"
                        onclick="deleteNotif(<?= $notif['id'] ?>)"
                        title="Delete">
                    <i class="bi bi-trash3"></i>
                </button>
            </div>

        </div>

    <?php endforeach; ?>

    <!-- Empty state (hidden by default) -->
    <div class="empty-state py-5 d-none" id="notifEmpty">
        <div class="empty-state-icon"><i class="bi bi-bell-slash"></i></div>
        <h4>No notifications</h4>
        <p>You're all caught up — nothing here right now.</p>
    </div>

</div>

<!-- ── CSS ─────────────────────────────────────────────────── -->
<style>
.notif-count-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #e2e8f0;
    color: #64748b;
    font-size: .68rem;
    font-weight: 700;
    min-width: 20px;
    height: 20px;
    border-radius: 50px;
    padding: 0 6px;
    margin-left: 5px;
}
.notif-count-badge--primary { background: #dbeafe; color: #2563eb; }

.notif-item {
    display: flex;
    align-items: flex-start;
    gap: 16px;
    padding: 20px 22px;
    border-bottom: 1px solid #f1f5f9;
    transition: .22s;
    position: relative;
}
.notif-item:last-child { border-bottom: none; }
.notif-item:hover      { background: #f8fafc; }
.notif-item--unread    { background: #fafbff; }
.notif-item--unread:hover { background: #f0f6ff; }

.notif-icon {
    width: 46px; height: 46px; min-width: 46px;
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.15rem;
    flex-shrink: 0;
}

.notif-content { flex: 1; min-width: 0; }
.notif-title {
    font-size: .93rem;
    font-weight: 700;
    color: #0f172a;
    display: flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 4px;
}
.notif-unread-dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: #2563eb;
    flex-shrink: 0;
}
.notif-message {
    font-size: .86rem;
    color: #64748b;
    line-height: 1.6;
    margin-bottom: 6px;
}
.notif-message strong { color: #334155; }
.notif-time {
    font-size: .76rem;
    color: #94a3b8;
    display: flex;
    align-items: center;
}

.notif-actions { display: flex; gap: 6px; flex-shrink: 0; }
.notif-action-btn {
    width: 32px; height: 32px;
    border-radius: 8px;
    border: none;
    background: #f1f5f9;
    color: #64748b;
    cursor: pointer;
    display: flex; align-items: center; justify-content: center;
    font-size: .85rem;
    transition: .2s;
}
.notif-action-btn:hover { background: #dbeafe; color: #2563eb; }
.notif-action-btn--delete:hover { background: #fee2e2; color: #ef4444; }

/* Dark mode */
[data-bs-theme="dark"] .notif-item        { border-bottom-color: #21262d; }
[data-bs-theme="dark"] .notif-item:hover  { background: #161b22; }
[data-bs-theme="dark"] .notif-item--unread{ background: #0d1a2d; }
[data-bs-theme="dark"] .notif-title       { color: #f0f6fc; }
[data-bs-theme="dark"] .notif-message     { color: #8b949e; }
[data-bs-theme="dark"] .notif-message strong { color: #c9d1d9; }
[data-bs-theme="dark"] .notif-action-btn  { background: #21262d; color: #8b949e; }
[data-bs-theme="dark"] .dash-card         { background: #161b22; }
</style>

<!-- ── JS ──────────────────────────────────────────────────── -->
<script>
function markRead(id) {
    const item = document.getElementById('notif-' + id);
    if (!item) return;
    item.classList.remove('notif-item--unread');
    item.dataset.read = 'true';
    item.querySelector('.notif-unread-dot')?.remove();
    item.querySelector('[onclick*="markRead"]')?.remove();
    updateCounts();
}

function deleteNotif(id) {
    const item = document.getElementById('notif-' + id);
    if (!item) return;
    item.style.transition = 'opacity .3s, transform .3s';
    item.style.opacity    = '0';
    item.style.transform  = 'translateX(20px)';
    setTimeout(() => { item.remove(); updateCounts(); checkEmpty(); }, 320);
}

function markAllRead() {
    document.querySelectorAll('.notif-item--unread').forEach(item => {
        item.classList.remove('notif-item--unread');
        item.dataset.read = 'true';
        item.querySelector('.notif-unread-dot')?.remove();
        item.querySelector('[onclick*="markRead"]')?.remove();
    });
    updateCounts();
}

function filterNotifs(filter, btn) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.notif-item').forEach(item => {
        const isRead = item.dataset.read === 'true';
        item.style.display = filter === 'all'
            ? ''
            : filter === 'unread' ? (isRead ? 'none' : '')
            : (!isRead ? 'none' : '');
    });
    checkEmpty();
}

function updateCounts() {
    const unread = document.querySelectorAll('.notif-item--unread').length;
    document.querySelector('[onclick*="unread"] .notif-count-badge')?.textContent && (
        document.querySelector('[onclick*="unread"] .notif-count-badge').textContent = unread
    );
}

function checkEmpty() {
    const visible = [...document.querySelectorAll('.notif-item')]
        .filter(i => i.style.display !== 'none').length;
    document.getElementById('notifEmpty')?.classList.toggle('d-none', visible > 0);
}
</script>
