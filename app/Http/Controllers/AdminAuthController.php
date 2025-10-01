<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class AdminAuthController extends Controller
{
  public function showLoginForm()
  {
    $session = Auth::guard('admin')->check();
    if ($session) {
      // If the user is a locksmith and the profile is completed, redirect to the dashboard
      return redirect()->route('dashboard-analytics');
    }

    return view('content.admin.authentications.auth-login-basic');
  }


  public function login(Request $request)
  {
    $credentials = $request->validate([
      'email' => 'required|email',
      'password' => 'required',
    ]);

    if (Auth::guard('admin')->attempt($credentials)) {
      $user = Auth::guard('admin')->user();

      if ($user->role === 'admin') {
        // Store admin session
        Session::put('admin_logged_in', true);
        Session::put('admin_id', $user->id);
        Session::put('admin_name', $user->name);

        return redirect()->route('dashboard-analytics');
      } else {
        Auth::guard('admin')->logout();
        return redirect()->back()->with('error', 'Access denied.');
      }
    }

    return redirect()->back()->with('error', 'Invalid credentials.');
  }

  public function logout(Request $request)
  {
    logger('Before Logout From Admin controller- Session Data:', Session::all());
    Auth::guard('admin')->logout();
    // Session::flush();
    // Remove admin-specific session data
    Session::forget('admin_logged_in');
    Session::forget('admin_id');
    Session::forget('admin_name');

    logger('After Logout From Admin controller- Session Data:', Session::all());
    $request->session()->regenerateToken();

    return redirect()->route('admin.login');
  }
}
