<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'Certificate') ?> | Blackburn Business Academy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *{box-sizing:border-box} body{margin:0;background:#eef2f7;color:#172033;font-family:Inter,Arial,sans-serif}.certificate-toolbar{max-width:1120px;margin:22px auto 12px;display:flex;justify-content:space-between;align-items:center;gap:12px;padding:0 18px}.certificate-toolbar a,.certificate-toolbar button{border:0;border-radius:8px;padding:10px 16px;text-decoration:none;font:600 14px Inter,Arial;cursor:pointer}.btn-back{background:#fff;color:#334155;border:1px solid #cbd5e1!important}.btn-print{background:#163a6b;color:#fff}.certificate-shell{padding:10px 18px 36px}@media print{body{background:#fff}.certificate-toolbar{display:none}.certificate-shell{padding:0}@page{size:landscape;margin:8mm}}
    </style>
</head>
<body>
    <div class="certificate-toolbar">
        <a class="btn-back" href="<?= BASE_URL ?>/student/certificates"><i class="bi bi-arrow-left"></i> Back to Certificates</a>
        <button class="btn-print" type="button" onclick="window.print()"><i class="bi bi-printer"></i> Print / Save as PDF</button>
    </div>
    <div class="certificate-shell"><?= $content ?></div>
</body>
</html>
