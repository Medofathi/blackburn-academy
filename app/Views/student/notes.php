<?php
/**
 * My Personal Notes
 * Variables: $notes (array), $user
 */

use App\Core\Auth;

$user = $user ?? Auth::user();
$notes = $notes ?? [];
?>

<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="card p-3">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <div>
                            <h3 class="mb-0">My Personal Notes</h3>
                            <div class="text-muted">All notes you saved while studying lessons. Click a note to open the lesson and continue editing.</div>
                        </div>
                        <div>
                            <a href="<?= BASE_URL ?>/student/dashboard" class="btn btn-sm btn-outline-secondary">Back to Dashboard</a>
                        </div>
                    </div>

                    <?php if (empty($notes)): ?>
                        <div class="p-4 text-center text-muted">You have no personal notes yet. Open a lesson and add notes from the Notes tab.</div>
                    <?php else: ?>
                        <div class="list-group">
                            <?php foreach ($notes as $note): ?>
                                <div class="list-group-item d-flex justify-content-between align-items-start" style="border-radius:8px;margin-bottom:10px;">
                                    <div style="flex:1;">
                                        <a href="<?= BASE_URL ?>/lesson?lesson_id=<?= (int)($note['lesson_id'] ?? 0) ?>" class="stretched-link" style="text-decoration:none;color:inherit;">
                                            <h5 style="margin:0 0 6px;"><?= htmlspecialchars($note['lesson_title'] ?: 'Lesson') ?></h5>
                                        </a>

                                        <div style="color:#6b7280;font-size:.9rem;margin-bottom:6px;">
                                            <?= htmlspecialchars($note['course_title'] ?: '') ?>
                                        </div>

                                        <div style="color:#374151;"><?= nl2br(htmlspecialchars(strlen($note['content']) > 400 ? substr($note['content'], 0, 400) . '...' : $note['content'])) ?></div>

                                        <small class="text-muted d-block mt-2">Last updated: <?= htmlspecialchars($note['updated_at'] ?? $note['created_at'] ?? '') ?></small>
                                    </div>

                                    <div style="margin-left:12px;display:flex;flex-direction:column;gap:8px;">
                                        <a href="<?= BASE_URL ?>/lesson?lesson_id=<?= (int)($note['lesson_id'] ?? 0) ?>" class="btn btn-sm btn-primary">Open Lesson</a>

                                        <form action="<?= BASE_URL ?>/student/notes/<?= (int)$note['id'] ?>/delete" method="POST" onsubmit="return confirm('Delete this note?');">
                                            <input type="hidden" name="_csrf" value="<?= \App\Core\Session::csrf() ?>">
                                            <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                        </form>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                </div>
            </div>
        </div>
    </div>
</section>
