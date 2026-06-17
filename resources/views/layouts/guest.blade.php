<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'StudentHub AI') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * { font-family: 'Poppins', sans-serif; }
        body {
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 50%, #0f3460 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .auth-card {
            background: #fff;
            border-radius: 24px;
            padding: 44px 40px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 40px 80px rgba(0,0,0,.35);
        }
        .auth-logo {
            font-size: 2rem;
            font-weight: 800;
            color: #1a1a2e;
            text-decoration: none;
        }
        .auth-logo span { color: #667eea; }
        .form-control, .form-select {
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            padding: 11px 14px;
            font-size: .93rem;
            transition: all .2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102,126,234,.12);
        }
        .form-control.is-invalid { border-color: #ef4444; }
        .btn-auth {
            background: linear-gradient(135deg, #667eea, #764ba2);
            border: none;
            color: #fff;
            padding: 13px;
            border-radius: 12px;
            font-weight: 600;
            font-size: .97rem;
            width: 100%;
            transition: all .3s;
        }
        .btn-auth:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 25px rgba(102,126,234,.4);
            color: #fff;
        }
        .divider {
            text-align: center;
            position: relative;
            color: #9ca3af;
            font-size: .85rem;
            margin: 20px 0;
        }
        .divider::before, .divider::after {
            content: ''; position: absolute;
            top: 50%; width: calc(50% - 24px);
            height: 1px; background: #e5e7eb;
        }
        .divider::before { left: 0; }
        .divider::after  { right: 0; }
        .back-link {
            color: rgba(255,255,255,.7);
            text-decoration: none;
            font-size: .85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-bottom: 24px;
            transition: color .2s;
        }
        .back-link:hover { color: #fff; }
    </style>
</head>
<body>
    <div>
        <a href="{{ url('/') }}" class="back-link d-block text-center mb-3">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>

        <div class="auth-card">
            <div class="text-center mb-4">
                <a href="{{ url('/') }}" class="auth-logo text-decoration-none">
                    🎓 <span>StudentHub</span> AI
                </a>
            </div>
            {{ $slot }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
