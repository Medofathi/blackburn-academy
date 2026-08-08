<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Core\Database;
use App\Services\ActivityTableService;
use App\Support\SafeHtml;

$pdo = Database::getInstance()->getConnection();
$failures = [];

try {
    $statement = $pdo->query(
        "SELECT cl.content, lb.settings
         FROM course_lessons cl
         INNER JOIN lesson_blocks lb ON lb.lesson_id = cl.id
         WHERE cl.slug = 'understand-customers-and-demand'
           AND lb.type = 'activity_table'
           AND JSON_UNQUOTE(JSON_EXTRACT(lb.settings, '$.seed_key')) = 'customer-demand-map'
         LIMIT 1"
    );
    $row = $statement->fetch(PDO::FETCH_ASSOC);
    if (!$row) {
        throw new RuntimeException('The seeded customer-map activity was not found.');
    }

    $settings = json_decode((string)$row['settings'], true, 512, JSON_THROW_ON_ERROR);
    $settings = (new ActivityTableService())->normalizeSettings($settings, true);
    $heading = (string)$settings['placement_heading'];
    $html = SafeHtml::render((string)$row['content']);
    $pattern = '#<h([1-6])[^>]*>\\s*' . preg_quote($heading, '#') . '\\s*</h\\1>\\s*<table\\b[^>]*>.*?</table>#is';
    $replacementCount = 0;
    $updated = (string)preg_replace($pattern, '<section data-test-activity="customer-demand-map"></section>', $html, 1, $replacementCount);

    if ($replacementCount !== 1) {
        $failures[] = 'Expected exactly one matching activity heading and static table.';
    }
    if (!str_contains($updated, 'data-test-activity="customer-demand-map"')) {
        $failures[] = 'The interactive activity marker was not inserted.';
    }
    if (!str_contains($updated, 'Activity 2B: Demand-influence scan')) {
        $failures[] = 'A later lesson worksheet was removed by the placement pattern.';
    }
    if (count($settings['rows']) !== 7 || count($settings['columns']) !== 3) {
        $failures[] = 'The seeded customer map should contain seven rows and three response columns.';
    }
    if (($settings['columns'][2]['type'] ?? '') !== 'checkbox') {
        $failures[] = 'The evidence column should render as checkboxes.';
    }
} catch (Throwable $exception) {
    $failures[] = $exception::class . ': ' . $exception->getMessage();
}

if ($failures !== []) {
    fwrite(STDERR, "Activity placement test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "Activity placement test passed.\n";
