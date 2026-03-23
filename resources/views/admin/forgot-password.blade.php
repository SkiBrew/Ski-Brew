<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Forgot Password</title>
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
                <div style="font-size: 2.5rem;">🔐</div>
                <h4 class="fw-bold" style="color: #000067;">Forgot Password</h4>
                <p class="text-muted small">Enter the admin email address and we'll send you a 6-digit OTP.</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.send-otp') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold">Admin Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="admin@example.com"
                           value="{{ old('email') }}" required autofocus>
                </div>
                <button type="submit" class="btn btn-navy w-100 py-2 fw-bold">Send OTP</button>
            </form>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('admin.login') }}" class="btn-back fw-bold">← Back to Login</a>
        </div>
    </div>
</body>
</html>
