<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Staff Login</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        :root { --navy: #000067; --camel: #C19A6B; }
        body {
            background: var(--navy);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }
        .login-wrap { width: 100%; max-width: 420px; padding: 20px; }
        .login-card { border-radius: 24px; border: none; box-shadow: 0 20px 60px rgba(0,0,0,0.4); }
        .logo-ring {
            width: 90px; height: 90px; border-radius: 50%;
            border: 4px solid var(--camel); background: white;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px; overflow: hidden;
        }
        .logo-ring img { width: 100%; height: 100%; object-fit: cover; }
        .form-control:focus { border-color: var(--navy); box-shadow: 0 0 0 3px rgba(0,0,103,0.1); }
        .btn-login {
            background: var(--navy); color: white; border-radius: 50px;
            padding: 12px; font-weight: 800; letter-spacing: 1px;
            border: none; transition: 0.2s;
        }
        .btn-login:hover { background: #00008a; color: white; }
        .divider { border-color: rgba(0,0,0,0.1); }
        .btn-admin-link {
            color: var(--navy); font-size: 0.85rem; font-weight: 600;
            text-decoration: none; opacity: 0.6; transition: 0.2s;
        }
        .btn-admin-link:hover { opacity: 1; color: var(--navy); }
        .camel-text { color: var(--camel); }
        .toggle-pw {
            cursor: pointer; background: white; border: 1px solid #dee2e6;
            border-left: none; border-radius: 0 8px 8px 0; padding: 0 14px;
            font-size: 1.1rem; color: #888; transition: 0.2s;
        }
        .toggle-pw:hover { color: var(--navy); }
    </style>
</head>
<body>
    <div class="login-wrap">

        {{-- Logo above card --}}
        <div class="text-center mb-3">
            <div class="logo-ring">
                <img src="{{ asset('images/ski-brew-logo.png') }}" alt="Ski Brew">
            </div>
            <h4 class="fw-bold text-white mb-0">SKI BREW</h4>
            <small class="camel-text fw-bold">CASHIER PORTAL</small>
        </div>

        <div class="card login-card p-4">
            <h5 class="fw-bold text-center mb-1" style="color: var(--navy);">Staff Login</h5>
            <p class="text-muted text-center small mb-4">Enter your credentials to continue</p>

            @if($errors->any())
                <div class="alert alert-danger small py-2 rounded-3">{{ $errors->first() }}</div>
            @endif

            <form action="/staff/login" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold text-muted">USERNAME</label>
                    <input type="text" name="username" class="form-control form-control-lg"
                           placeholder="Enter username" value="{{ old('username') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">PASSWORD</label>
                    <div class="input-group">
                        <input type="password" name="password" id="staffPassword"
                               class="form-control form-control-lg"
                               placeholder="Enter password" required>
                        <button type="button" class="toggle-pw" onclick="togglePassword('staffPassword', 'staffEye')">
                            <span id="staffEye">👁️</span>
                        </button>
                    </div>
                </div>
                <button type="submit" class="btn btn-login w-100 mb-3">LOG IN</button>
            </form>

            <hr class="divider">
            <div class="text-center">
                <a href="{{ route('admin.login') }}" class="btn-admin-link">🔐 Admin Access</a>
            </div>
        </div>

    </div>

    <script>
        function togglePassword(inputId, eyeId) {
            const input = document.getElementById(inputId);
            const eye = document.getElementById(eyeId);
            if (input.type === 'password') {
                input.type = 'text';
                eye.textContent = '🙈';
            } else {
                input.type = 'password';
                eye.textContent = '👁️';
            }
        }
    </script>
</body>
</html>
