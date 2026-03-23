<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Reset Password</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #000067; min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; max-width: 400px; width: 100%; margin: auto; }
        .btn-navy { background: #000067; color: white; border-radius: 50px; border: none; }
        .btn-navy:hover { background: #00008a; color: white; }
        .btn-back { border: 2px solid rgba(255,255,255,0.4); color: rgba(255,255,255,0.8); border-radius: 50px; background: transparent; transition: 0.2s; text-decoration: none; display: inline-block; padding: 8px 24px; }
        .btn-back:hover { border-color: white; color: white; background: rgba(255,255,255,0.1); }
    </style>
</head>
<body>
    <div style="width:100%">
        <div class="card shadow-lg p-4">
            <div class="text-center mb-4">
                <div style="font-size: 2.5rem;">🔑</div>
                <h4 class="fw-bold" style="color: #000067;">Set New Password</h4>
                <p class="text-muted small">OTP verified! Choose a new password for the admin account.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.reset-password.submit') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label small fw-bold">New Password</label>
                    <input type="password" name="password" class="form-control" placeholder="Min. 6 characters" required>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold">Confirm New Password</label>
                    <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                </div>
                <button type="submit" class="btn btn-navy w-100 py-2 fw-bold">Update Password</button>
            </form>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('admin.login') }}" class="btn-back fw-bold">← Back to Login</a>
        </div>
    </div>
</body>
</html>
