<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Ski Brew | Verify OTP</title>
    <link href="{{ asset('css/bootstrap.min.css') }}" rel="stylesheet">
    <style>
        body { background: #000067; min-height: 100vh; display: flex; align-items: center; font-family: 'Segoe UI', sans-serif; }
        .card { border-radius: 20px; max-width: 400px; width: 100%; margin: auto; }
        .btn-navy { background: #000067; color: white; border-radius: 50px; border: none; }
        .btn-navy:hover { background: #00008a; color: white; }
        .btn-back { border: 2px solid rgba(255,255,255,0.4); color: rgba(255,255,255,0.8); border-radius: 50px; background: transparent; transition: 0.2s; text-decoration: none; display: inline-block; padding: 8px 24px; }
        .btn-back:hover { border-color: white; color: white; background: rgba(255,255,255,0.1); }
        .otp-input { font-size: 2rem; font-weight: 800; letter-spacing: 0.5rem; text-align: center; border: 2px solid #000067; border-radius: 12px; padding: 12px; }
        .otp-input:focus { border-color: #C19A6B; box-shadow: 0 0 0 3px rgba(193,154,107,0.2); outline: none; }
    </style>
</head>
<body>
    <div style="width:100%">
        <div class="card shadow-lg p-4">
            <div class="text-center mb-4">
                <div style="font-size: 2.5rem;">📧</div>
                <h4 class="fw-bold" style="color: #000067;">Check Your Email</h4>
                <p class="text-muted small">
                    We sent a 6-digit OTP to
                    @if(session('otp_email'))
                        <strong>{{ session('otp_email') }}</strong>
                    @else
                        your admin email
                    @endif.
                    It expires in <strong>10 minutes</strong>.
                </p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small py-2">{{ $errors->first() }}</div>
            @endif

            <form action="{{ route('admin.verify-otp.submit') }}" method="POST">
                @csrf
                <div class="mb-4">
                    <label class="form-label small fw-bold text-center d-block">Enter OTP</label>
                    <input type="text" name="otp" class="form-control otp-input"
                           maxlength="6" placeholder="000000"
                           inputmode="numeric" pattern="[0-9]{6}" required autofocus>
                </div>
                <button type="submit" class="btn btn-navy w-100 py-2 fw-bold">Verify OTP</button>
            </form>

            <div class="text-center mt-3">
                <a href="{{ route('admin.forgot-password') }}" class="text-muted small">Didn't receive it? Send again</a>
            </div>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('admin.login') }}" class="btn-back fw-bold">← Back to Login</a>
        </div>
    </div>
</body>
</html>
