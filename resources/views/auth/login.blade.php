<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Kurirqu Express Hub</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        .login-container {
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: radial-gradient(circle at top right, rgba(99, 102, 241, 0.15), transparent), var(--bg-primary);
        }
        .login-card {
            width: 100%;
            max-width: 440px;
            padding: 40px;
            position: relative;
        }
        .login-logo {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-bottom: 32px;
            text-align: center;
        }
        .login-logo-icon {
            width: 48px;
            height: 48px;
            background: linear-gradient(135deg, var(--primary), var(--info));
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 8px 24px var(--primary-glow);
            margin-bottom: 16px;
        }
        .login-logo-icon svg {
            color: white;
            width: 28px;
            height: 28px;
        }
        .login-title {
            font-size: 24px;
            font-weight: 800;
            color: white;
            margin-bottom: 6px;
        }
        .login-subtitle {
            font-size: 13px;
            color: var(--text-secondary);
        }
        .error-banner {
            background: var(--danger-glow);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #fca5a5;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            margin-bottom: 24px;
            display: flex;
            align-items: flex-start;
            gap: 8px;
        }
        .error-banner svg {
            flex-shrink: 0;
            width: 18px;
            height: 18px;
            margin-top: 1px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-card glass">
            <div class="login-logo">
                <div class="login-logo-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 0 1-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 0 1-3 0m3 0a1.5 1.5 0 0 0-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124l-.208-3.32a3.375 3.375 0 0 0-3.353-3.156h-2.25M6.75 15.75H3v-3.375c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 4.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-.446-.26-.848-.668-1.029l-3.291-1.462A2.25 2.25 0 0 0 14.25 9.75H12" />
                    </svg>
                </div>
                <h1 class="login-title">Kurirqu Express</h1>
                <p class="login-subtitle">Dashboard Monitoring & WhatsApp Auto-Reply</p>
            </div>

            @if ($errors->any())
                <div class="error-banner">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m9.75 9.75 4.5 4.5m0-4.5-4.5 4.5M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <div>
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                </div>
            @endif

            <form action="{{ route('login.post') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label for="email" class="form-label">Email Gudang</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="admin@kurirqu.com" value="{{ old('email') }}" required autofocus>
                </div>

                <div class="form-group" style="margin-bottom: 28px;">
                    <label for="password" class="form-label">Kata Sandi</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 16px;">
                    Masuk ke Dashboard
                </button>
            </form>
        </div>
    </div>
</body>
</html>
