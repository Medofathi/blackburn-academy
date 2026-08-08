<?php

declare(strict_types=1);

define('BASE_PATH', dirname(__DIR__));
require BASE_PATH . '/app/autoload.php';

use App\Support\SafeHtml;

$input = '<h2 class="key-point" onclick="alert(1)">Heading</h2>'
    . '<script>alert(2)</script>'
    . '<a href="javascript:alert(3)" target="_blank">Unsafe</a>'
    . '<a href="https://example.com" target="_blank">Safe</a>'
    . '<form><input name="secret"></form>'
    . '<table><tr><td>Value</td></tr></table>';
$output = SafeHtml::render($input);

$failures = [];
foreach (['<script', 'onclick=', 'javascript:', '<form', '<input'] as $forbidden) {
    if (stripos($output, $forbidden) !== false) {
        $failures[] = "Unsafe fragment remained: {$forbidden}";
    }
}
if (!str_contains($output, 'class="key-point"')) {
    $failures[] = 'Approved class attribute was removed.';
}
if (!str_contains($output, 'href="https://example.com"')) {
    $failures[] = 'Approved HTTPS link was removed.';
}
if (!str_contains($output, 'rel="noopener noreferrer"')) {
    $failures[] = 'External target link was not hardened.';
}
if (!str_contains($output, '<table>')) {
    $failures[] = 'Approved instructional table markup was removed.';
}

if ($failures !== []) {
    fwrite(STDERR, "Safe HTML test failed:\n- " . implode("\n- ", $failures) . "\n");
    exit(1);
}

echo "Safe HTML test passed.\n";
