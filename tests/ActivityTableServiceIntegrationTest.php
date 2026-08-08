<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Core\Database;
use App\Models\LessonActivityResponse;
use App\Models\LessonBlock;
use App\Services\ActivityTableService;

$pdo = Database::getInstance()->getConnection();
$failures = [];
$pdo->beginTransaction();

try {
    $pdo->prepare(
        "INSERT INTO enrollments
            (student_id, course_id, progress, status, enrolled_at, started_at, last_activity_at, updated_at)
         VALUES
            (3, 22, 0, 'active', CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP, CURRENT_TIMESTAMP)
         ON DUPLICATE KEY UPDATE status = 'active', updated_at = CURRENT_TIMESTAMP"
    )->execute();

    $settings = [
        'version' => 1,
        'prompt_header' => 'Question',
        'columns' => [
            [
                'id' => 'current',
                'label' => 'Current customers',
                'type' => 'textarea',
                'required' => true,
                'placeholder' => 'Describe them',
            ],
            [
                'id' => 'verified',
                'label' => 'Evidence verified',
                'type' => 'checkbox',
                'required' => true,
            ],
        ],
        'rows' => [
            ['id' => 'who', 'prompt' => 'Who are they?'],
            ['id' => 'where', 'prompt' => 'Where are they located?'],
        ],
        'save_button' => ['label' => 'Save Map', 'style' => 'success', 'icon' => 'bi-check2-circle'],
        'reset_button' => ['enabled' => true, 'label' => 'Clear', 'style' => 'outline-secondary', 'icon' => 'bi-arrow-counterclockwise'],
        'show_completion' => true,
    ];

    $blockModel = new LessonBlock();
    $blockId = $blockModel->createBlock(
        84,
        'activity_table',
        'Automated Customer Map Test',
        'Complete the map.',
        $settings,
        null,
        null,
        null,
        'bi-table',
        'published'
    );

    $service = new ActivityTableService();
    $partial = $service->save(3, $blockId, [
        'who:current' => '<b>Independent retailers</b>',
        'who:verified' => true,
        'where:current' => 'Regional centres',
        'where:verified' => false,
        'unknown:key' => 'must not be stored',
    ]);

    if ($partial['completion_percent'] !== 75 || $partial['is_complete']) {
        $failures[] = 'Partial required-cell completion should be 75% and incomplete.';
    }
    if (($partial['responses']['who:current'] ?? '') !== 'Independent retailers') {
        $failures[] = 'Learner text was not sanitized correctly.';
    }
    if (array_key_exists('unknown:key', $partial['responses'])) {
        $failures[] = 'Unknown response keys were not discarded.';
    }

    $complete = $service->save(3, $blockId, [
        'who:current' => 'Independent retailers',
        'who:verified' => true,
        'where:current' => 'Regional centres',
        'where:verified' => true,
    ]);

    if ($complete['completion_percent'] !== 100 || !$complete['is_complete']) {
        $failures[] = 'Complete required cells should produce 100% completion.';
    }
    if (empty($complete['record']['submitted_at'])) {
        $failures[] = 'The first complete submission time was not recorded.';
    }

    $responseModel = new LessonActivityResponse();
    if ($responseModel->countForBlock($blockId) !== 1) {
        $failures[] = 'Repeated saves should upsert one response record rather than create duplicates.';
    }
    $restored = $service->responsesForLesson(3, 84);
    if (($restored[$blockId]['responses']['where:current'] ?? '') !== 'Regional centres') {
        $failures[] = 'The saved response could not be restored for the lesson.';
    }

    $accessDenied = false;
    try {
        $service->save(5, $blockId, ['who:current' => 'Not enrolled']);
    } catch (RuntimeException $exception) {
        $accessDenied = str_contains($exception->getMessage(), 'enrolled');
    }
    if (!$accessDenied) {
        $failures[] = 'A non-enrolled student was not denied access.';
    }

    $invalidSettingsDenied = false;
    try {
        $service->normalizeSettings([
            'columns' => array_fill(0, ActivityTableService::MAX_COLUMNS + 1, ['label' => 'Extra', 'type' => 'text']),
            'rows' => [['prompt' => 'One row']],
        ], true);
    } catch (InvalidArgumentException) {
        $invalidSettingsDenied = true;
    }
    if (!$invalidSettingsDenied) {
        $failures[] = 'An activity with too many columns was not rejected.';
    }

    $service->reset(3, $blockId);
    if ($responseModel->countForBlock($blockId) !== 0) {
        $failures[] = 'Reset did not remove the learner response.';
    }
} catch (Throwable $exception) {
    $failures[] = $exception::class . ': ' . $exception->getMessage();
} finally {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
}

if ($failures !== []) {
    fwrite(STDERR, "Activity table integration test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "Activity table integration test passed.\n";
