<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Admin Login</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #000067; min-height: 100vh; display: flex; align-items: center; }
        .login-card { border-radius: 20px; max-width: 400px; width: 100%; margin: auto; }
        .btn-navy { background: #000067; color: white; border-radius: 50px; border: none; }
        .btn-navy:hover { background: #00008a; color: white; }
        .btn-back { border: 2px solid rgba(255,255,255,0.4); color: rgba(255,255,255,0.8); border-radius: 50px; background: transparent; transition: 0.2s; }
        .btn-back:hover { border-color: white; color: white; background: rgba(255,255,255,0.1); }
        .forgot-link { color: #000067; font-size: 0.85rem; font-weight: 600; text-decoration: none; }
        .forgot-link:hover { text-decoration: underline; color: #000067; }
        .toggle-pw { cursor: pointer; background: none; border: none; color: #888; padding: 0 12px; font-size: 1.1rem; }
        .toggle-pw:hover { color: #000067; }
    </style>
</head>
<body>
    <div style="width:100%">
        <div class="card login-card shadow-lg p-4">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: #000067;">ADMIN ACCESS</h2>
                <p class="text-muted small">Please enter your credentials</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            @if(session('success'))
                <div class="alert alert-success small py-2">{{ session('success') }}</div>
            @endif

            <form action="{{ route('admin.login.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">Username</label>
                    <input type="text" name="username" class="form-control" required autofocus>
                </div>
                <div class="mb-2">
                    <label class="form-label small fw-bold">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="adminPassword" class="form-control" required>
                        <button type="button" class="toggle-pw input-group-text" onclick="togglePassword('adminPassword', 'adminEye')">
                            <span id="adminEye">👁️</span>
                        </button>
                    </div>
                </div>
                <div class="text-end mb-4">
                    <a href="{{ route('admin.forgot-password') }}" class="forgot-link">Forgot password?</a>
                </div>
                <button type="submit" class="btn btn-navy w-100 py-2 fw-bold">LOG IN</button>
            </form>
        </div>

        <div class="text-center mt-3">
            <a href="/cashier" class="btn btn-back px-4 py-2 fw-bold">← Back to Cashier</a>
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
