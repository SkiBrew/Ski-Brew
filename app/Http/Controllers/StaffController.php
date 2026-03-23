<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class StaffController extends Controller
{
    public function showLogin()
    {
        // If already logged in, go straight to cashier
        if (Session::get('staff_logged_in')) {
            return redirect('/cashier');
        }
        return view('staff-login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        $staff = DB::table('staff')->where('username', $request->username)->first();

        if ($staff && password_verify($request->password, $staff->password)) {
            Session::put('staff_logged_in', true);
            Session::put('staff_name', $staff->name);
            Session::put('staff_id', $staff->id);
            return redirect('/cashier');
        }

        return back()->withErrors(['message' => 'Invalid username or password.']);
    }

    public function logout()
    {
        Session::forget(['staff_logged_in', 'staff_name', 'staff_id']);
        return redirect('/staff/login');
    }
}
