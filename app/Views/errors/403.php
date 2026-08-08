<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Access Forbidden | Blackburn Business Academy</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&family=Inter:wght@400;500&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .error-card {
            background: #fff;
            border-radius: 28px;
            padding: 60px 48px;
            max-width: 540px;
            width: 100%;
            text-align: center;
            box-shadow: 0 30px 80px rgba(0,0,0,.35);
        }

        .error-icon-ring {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: linear-gradient(135deg, #fee2e2, #fecaca);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 28px;
            font-size: 2.8rem;
            color: #dc2626;
        }

        .error-code {
            font-family: 'Poppins', sans-serif;
            font-size: 5rem;
            font-weight: 900;
            color: #ef4444;
            line-height: 1;
            margin-bottom: 8px;
            letter-spacing: -2px;
        }

        .error-title {
            font-family: 'Poppins', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 14px;
        }

        .error-desc {
            font-size: .97rem;
            color: #64748b;
            line-height: 1.75;
            margin-bottom: 36px;
        }

        .error-actions {
            display: flex;
            gap: 12px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 13px 28px;
            font-family: 'Poppins', sans-serif;
            font-weight: 700;
            font-size: .93rem;
            text-decoration: none;
            transition: .25s;
        }
        .btn-home:hover {
            background: #1d4ed8;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(37,99,235,.35);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: transparent;
            color: #64748b;
            border: 1.5px solid #e2e8f0;
            border-radius: 50px;
            padding: 12px 28px;
            font-family: 'Poppins', sans-serif;
            font-weight: 600;
            font-size: .93rem;
            text-decoration: none;
            transition: .25s;
            cursor: pointer;
        }
        .btn-back:hover {
            border-color: #94a3b8;
            color: #334155;
            transform: translateY(-2px);
        }

        .error-role-info {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 18px;
            font-size: .83rem;
            color: #64748b;
            margin-top: 28px;
            text-align: left;
        }
        .error-role-info strong { color: #0f172a; }
    </style>
</head>
<body>

    <div class="error-card">

        <div class="error-icon-ring">
            <i class="bi bi-shield-fill-x"></i>
        </div>

        <div class="error-code">403</div>
        <h1 class="error-title">Access Forbidden</h1>

        <p class="error-desc">
            You don't have permission to access this page.
            This area is restricted to authorised users only.
            If you believe this is a mistake, please contact support.
        </p>

        <div class="error-actions">
            <a href="<?= defined('BASE_URL') ? BASE_URL : '/' ?>" class="btn-home">
                <i class="bi bi-house-fill"></i>
                Go to Homepage
            </a>
            <button onclick="history.back()" class="btn-back">
                <i class="bi bi-arrow-left"></i>
                Go Back
            </button>
        </div>

        <?php if (defined('App\Core\Auth') || class_exists('App\Core\Auth')): ?>
            <?php
            $authUser = \App\Core\Auth::user();
            if ($authUser):
            ?>
                <div class="error-role-info">
                    <strong>Logged in as:</strong> <?= htmlspecialchars($authUser['first_name'] . ' ' . $authUser['last_name']) ?>
                    — your account role does not have access to this resource.
                    <a href="<?= BASE_URL ?>/logout" style="color:#ef4444;font-weight:600;text-decoration:none;">Sign out</a>
                    and log in with the correct account.
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</body>
</html>
