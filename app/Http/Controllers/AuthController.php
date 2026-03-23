<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;

class AuthController extends Controller
{
    // -------------------------------------------------------
    // HELPERS
    // -------------------------------------------------------

    /** Log an admin action to admin_logs */
    public static function log(string $action, string $details = ''): void
    {
        $adminId   = session('admin_id');
        $adminName = session('admin_name', 'Unknown');
        if (!$adminId) return;

        DB::table('admin_logs')->insert([
            'admin_user_id' => $adminId,
            'admin_name'    => $adminName,
            'action'        => $action,
            'details'       => $details ?: null,
            'created_at'    => now(),
            'updated_at'    => now(),
        ]);
    }

    // -------------------------------------------------------
    // LOGIN / LOGOUT
    // -------------------------------------------------------

    public function showLogin()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        $admin = DB::table('admin_users')
            ->where('username', $request->username)
            ->first();

        if ($admin && password_verify($request->password, $admin->password)) {
            Session::put('admin_logged_in', true);
            Session::put('admin_id',        $admin->id);
            Session::put('admin_name',      $admin->name);
            Session::put('admin_username',  $admin->username);
            Session::put('admin_is_super',  $admin->is_super);

            self::log('Logged in');

            return redirect()->route('admin.dashboard');
        }

        return back()->withErrors(['message' => 'Invalid credentials.']);
    }

    public function logout()
    {
        self::log('Logged out');
        Session::forget(['admin_logged_in', 'admin_id', 'admin_name', 'admin_username', 'admin_is_super']);
        return redirect()->route('admin.login');
    }

    // -------------------------------------------------------
    // FORGOT PASSWORD — Step 1: Show form & send OTP
    // -------------------------------------------------------

    public function showForgotPassword()
    {
        return view('admin.forgot-password');
    }

    public function sendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $adminEmail = env('ADMIN_EMAIL');

        if ($request->email !== $adminEmail) {
            return back()->withErrors(['message' => 'That email is not registered as the admin email.']);
        }

        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        Cache::put('admin_otp', $otp, now()->addMinutes(10));
        Cache::put('admin_otp_email', $request->email, now()->addMinutes(10));

        Mail::raw(
            "Your Ski Brew Admin password reset OTP is: {$otp}\n\nThis code expires in 10 minutes.\n\nIf you did not request this, please ignore this email.",
            function ($message) use ($request) {
                $message->to($request->email)
                        ->subject('Ski Brew Admin - Password Reset OTP');
            }
        );

        return redirect()->route('admin.verify-otp')
                         ->with('otp_email', $request->email);
    }

    // -------------------------------------------------------
    // FORGOT PASSWORD — Step 2: Verify OTP
    // -------------------------------------------------------

    public function showVerifyOtp()
    {
        return view('admin.verify-otp');
    }

    public function verifyOtp(Request $request)
    {
        $request->validate(['otp' => 'required|string|size:6']);

        $storedOtp = Cache::get('admin_otp');

        if (!$storedOtp) {
            return back()->withErrors(['message' => 'OTP has expired. Please request a new one.']);
        }

        if ($request->otp !== $storedOtp) {
            return back()->withErrors(['message' => 'Incorrect OTP. Please try again.']);
        }

        Cache::forget('admin_otp');
        Session::put('otp_verified', true);

        return redirect()->route('admin.reset-password');
    }

    // -------------------------------------------------------
    // FORGOT PASSWORD — Step 3: Reset Password
    // -------------------------------------------------------

    public function showResetPassword()
    {
        if (!Session::get('otp_verified')) {
            return redirect()->route('admin.forgot-password');
        }
        return view('admin.reset-password');
    }

    public function resetPassword(Request $request)
    {
        if (!Session::get('otp_verified')) {
            return redirect()->route('admin.forgot-password');
        }

        $request->validate([
            'password'              => 'required|min:6',
            'password_confirmation' => 'required|same:password',
        ]);

        // Update the super admin password in the DB
        DB::table('admin_users')
            ->where('is_super', true)
            ->update([
                'password'   => password_hash($request->password, PASSWORD_BCRYPT),
                'updated_at' => now(),
            ]);

        // Also keep .env in sync for reference
        $envPath    = base_path('.env');
        $envContent = file_get_contents($envPath);
        if (strpos($envContent, 'ADMIN_PASSWORD=') !== false) {
            $envContent = preg_replace('/ADMIN_PASSWORD=.*/', 'ADMIN_PASSWORD=' . $request->password, $envContent);
        } else {
            $envContent .= "\nADMIN_PASSWORD=" . $request->password;
        }
        file_put_contents($envPath, $envContent);

        Session::forget('otp_verified');
        Cache::forget('admin_otp_email');

        return redirect()->route('admin.login')
                         ->with('success', '✅ Password updated successfully! Please log in with your new password.');
    }
}
