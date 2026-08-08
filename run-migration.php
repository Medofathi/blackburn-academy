<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(404);
    exit;
}

$config = require __DIR__ . '/config/database.php';
$migrationFile = __DIR__ . '/database/migrations/005_extend_users_table_authentication.sql';

if (!is_file($migrationFile)) {
    fwrite(STDERR, "Migration file not found: {$migrationFile}\n");
    exit(1);
}

$dsn = sprintf(
    '%s:host=%s;port=%s;dbname=%s;charset=%s',
    $config['driver'],
    $config['host'],
    $config['port'],
    $config['database'],
    $config['charset']
);

try {
    $pdo = new PDO($dsn, $config['username'], $config['password'], $config['options']);
    $sql = (string)file_get_contents($migrationFile);
    $lines = array_filter(
        array_map('trim', explode("\n", $sql)),
        static fn(string $line): bool => $line !== '' && !str_starts_with($line, '--')
    );
    $statements = array_filter(array_map('trim', explode(';', implode(' ', $lines))));

    foreach ($statements as $statement) {
        $pdo->exec($statement);
    }

    echo "Database migration 005 applied successfully.\n";
} catch (Throwable $exception) {
    fwrite(STDERR, 'Migration failed: ' . $exception->getMessage() . PHP_EOL);
    exit(1);
}
