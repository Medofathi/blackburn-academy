<?php

declare(strict_types=1);

use App\Core\Session;
use App\Support\SafeHtml;

$activityBlock = $activityBlock ?? [];
$activitySettings = is_array($activityBlock['settings'] ?? null) ? $activityBlock['settings'] : [];
$activityResponse = is_array($activityResponse ?? null) ? $activityResponse : [];
$activityValues = is_array($activityResponse['responses'] ?? null) ? $activityResponse['responses'] : [];
$activityCanManage = !empty($activityCanManage);
$activityBlockId = (int)($activityBlock['id'] ?? 0);
$activityCompletion = (int)($activityResponse['completion_percent'] ?? 0);
$activityComplete = !empty($activityResponse['is_complete']);
$activityUpdatedAt = $activityResponse['updated_at'] ?? null;
$activityColumns = is_array($activitySettings['columns'] ?? null) ? $activitySettings['columns'] : [];
$activityRows = is_array($activitySettings['rows'] ?? null) ? $activitySettings['rows'] : [];
$saveButton = is_array($activitySettings['save_button'] ?? null) ? $activitySettings['save_button'] : [];
$resetButton = is_array($activitySettings['reset_button'] ?? null) ? $activitySettings['reset_button'] : [];
$showCompletion = !empty($activitySettings['show_completion']);
?>

<section class="lesson-activity-card <?= $activityComplete ? 'is-complete' : '' ?>"
         data-activity-block="<?= $activityBlockId ?>"
         data-interactive="<?= $activityCanManage ? '0' : '1' ?>">
    <header class="lesson-activity-header">
        <div class="lesson-activity-title-group">
            <span class="lesson-activity-icon"><i class="bi bi-ui-checks-grid"></i></span>
            <div>
                <span class="lesson-activity-eyebrow">Interactive lesson activity</span>
                <h4><?= htmlspecialchars((string)($activityBlock['title'] ?? 'Lesson Activity')) ?></h4>
            </div>
        </div>
        <?php if ($showCompletion): ?>
            <div class="lesson-activity-completion" data-activity-completion>
                <span class="lesson-activity-completion-value"><?= $activityCompletion ?>%</span>
                <span>required fields</span>
            </div>
        <?php endif; ?>
    </header>

    <?php if (!empty($activityBlock['content'])): ?>
        <div class="lesson-activity-instructions lesson-rich-content">
            <?= SafeHtml::render((string)$activityBlock['content']) ?>
        </div>
    <?php endif; ?>

    <?php if ($activityCanManage): ?>
        <div class="alert alert-info py-2 mb-3"><i class="bi bi-eye me-2"></i>Manager preview: fields are disabled and no learner response will be saved.</div>
    <?php endif; ?>

    <form class="lesson-activity-form" data-activity-form novalidate>
        <input type="hidden" data-activity-csrf value="<?= htmlspecialchars(Session::csrf()) ?>">
        <div class="lesson-activity-table-wrap">
            <table class="lesson-activity-table">
                <thead>
                    <tr>
                        <th scope="col" class="lesson-activity-prompt-column"><?= htmlspecialchars((string)($activitySettings['prompt_header'] ?? 'Question')) ?></th>
                        <?php foreach ($activityColumns as $column): ?>
                            <th scope="col">
                                <?= htmlspecialchars((string)($column['label'] ?? 'Response')) ?>
                                <?php if (!empty($column['required'])): ?><span class="lesson-activity-required" title="Required">*</span><?php endif; ?>
                            </th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($activityRows as $row): ?>
                        <tr>
                            <th scope="row" class="lesson-activity-prompt">
                                <span><?= htmlspecialchars((string)($row['prompt'] ?? 'Activity item')) ?></span>
                                <?php if (!empty($row['help'])): ?><small><?= htmlspecialchars((string)$row['help']) ?></small><?php endif; ?>
                            </th>
                            <?php foreach ($activityColumns as $column):
                                $key = (string)($row['id'] ?? '') . ':' . (string)($column['id'] ?? '');
                                $value = $activityValues[$key] ?? ($column['type'] === 'checkbox' ? false : '');
                                $label = (string)($row['prompt'] ?? 'Activity item') . ' — ' . (string)($column['label'] ?? 'Response');
                                $required = !empty($column['required']);
                                $disabled = $activityCanManage ? ' disabled' : '';
                            ?>
                                <td data-label="<?= htmlspecialchars((string)($column['label'] ?? 'Response')) ?>">
                                    <?php if (($column['type'] ?? '') === 'textarea'): ?>
                                        <textarea class="lesson-activity-input lesson-activity-textarea"
                                                  data-response-key="<?= htmlspecialchars($key) ?>"
                                                  maxlength="2000"
                                                  rows="3"
                                                  placeholder="<?= htmlspecialchars((string)($column['placeholder'] ?? '')) ?>"
                                                  aria-label="<?= htmlspecialchars($label) ?>"
                                                  <?= $required ? 'required' : '' ?><?= $disabled ?>><?= htmlspecialchars((string)$value) ?></textarea>
                                    <?php elseif (($column['type'] ?? '') === 'checkbox'): ?>
                                        <label class="lesson-activity-checkbox">
                                            <input type="checkbox"
                                                   data-response-key="<?= htmlspecialchars($key) ?>"
                                                   aria-label="<?= htmlspecialchars($label) ?>"
                                                   <?= !empty($value) ? 'checked' : '' ?>
                                                   <?= $required ? 'required' : '' ?><?= $disabled ?>>
                                            <span class="lesson-activity-checkmark"><i class="bi bi-check-lg"></i></span>
                                            <span class="visually-hidden"><?= htmlspecialchars($label) ?></span>
                                        </label>
                                    <?php elseif (($column['type'] ?? '') === 'display'): ?>
                                        <span class="lesson-activity-display">—</span>
                                    <?php else: ?>
                                        <input type="text"
                                               class="lesson-activity-input"
                                               data-response-key="<?= htmlspecialchars($key) ?>"
                                               maxlength="500"
                                               value="<?= htmlspecialchars((string)$value) ?>"
                                               placeholder="<?= htmlspecialchars((string)($column['placeholder'] ?? '')) ?>"
                                               aria-label="<?= htmlspecialchars($label) ?>"
                                               <?= $required ? 'required' : '' ?><?= $disabled ?>>
                                    <?php endif; ?>
                                </td>
                            <?php endforeach; ?>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <footer class="lesson-activity-actions">
            <?php if (!$activityCanManage): ?>
                <div class="lesson-activity-buttons">
                    <button type="submit" class="btn btn-<?= htmlspecialchars((string)($saveButton['style'] ?? 'success')) ?>" data-activity-save>
                        <i class="bi <?= htmlspecialchars((string)($saveButton['icon'] ?? 'bi-check2-circle')) ?> me-1"></i>
                        <?= htmlspecialchars((string)($saveButton['label'] ?? 'Save Activity')) ?>
                    </button>
                    <?php if (!empty($resetButton['enabled'])): ?>
                        <button type="button" class="btn btn-<?= htmlspecialchars((string)($resetButton['style'] ?? 'outline-secondary')) ?>" data-activity-reset>
                            <i class="bi <?= htmlspecialchars((string)($resetButton['icon'] ?? 'bi-arrow-counterclockwise')) ?> me-1"></i>
                            <?= htmlspecialchars((string)($resetButton['label'] ?? 'Clear Answers')) ?>
                        </button>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <div class="lesson-activity-save-meta">
                <div class="lesson-activity-status <?= $activityComplete ? 'is-success' : '' ?>" data-activity-status role="status" aria-live="polite">
                    <?php if ($activityUpdatedAt): ?>
                        <i class="bi bi-cloud-check me-1"></i>Saved <?= htmlspecialchars(date('j M Y, g:i a', strtotime((string)$activityUpdatedAt))) ?>
                    <?php else: ?>
                        <i class="bi bi-cloud me-1"></i>Not saved yet
                    <?php endif; ?>
                </div>
                <?php if ($showCompletion): ?>
                    <div class="lesson-activity-progress-track" aria-label="Required fields completed">
                        <span data-activity-progress-bar style="width:<?= max(0, min(100, $activityCompletion)) ?>%"></span>
                    </div>
                <?php endif; ?>
            </div>
        </footer>
    </form>
</section>
