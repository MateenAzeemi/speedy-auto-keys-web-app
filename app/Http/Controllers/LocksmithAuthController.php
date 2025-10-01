<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class LocksmithAuthController extends Controller
{
  public function showLocksmithLoginForm()
  {
    $session = Auth::guard('locksmith')->check() && Auth::guard('locksmith')->user()->role === 'locksmith' && Auth::guard('locksmith')->user()->profile_completed;
    if ($session) {
      // If the user is a locksmith and the profile is completed, redirect to the dashboard
      return redirect()->route('locksmith.dashboard');
    }

    return view('content.locksmith.authentications.auth-login-basic');
  }
  public function locksmithLogin(Request $request)
  {
    $request->validate([
      'email' => 'required|email',
      'password' => 'required',
    ]);

    $credentials = $request->only('email', 'password');

    if (Auth::guard('locksmith')->attempt($credentials)) {
      $user = Auth::guard('locksmith')->user();

      // Store session data common to all cases
      $sessionData = [
        'locksmith_logged_in' => true,
        'locksmith_id' => $user->id,
        'locksmith_name' => $user->name,
        'locksmith_email' => $user->email
      ];

      // Check if profile is incomplete
      if ($user->role === 'locksmith' && !$user->profile_completed) {
        Session::put($sessionData);
        Session::put('locksmith_user_id', $user->id);
        return redirect()->route('locksmith.profile.create')
          ->with('info', 'Please complete your profile to continue.');
      }

      // Handle account status cases
      switch ($user->status) {
        case 'pending':
          Auth::guard('locksmith')->logout();
          return redirect()->route('locksmith.login')
            ->with('error', 'Your account is pending approval. Please wait for admin approval.');

        case 'rejected':
          Auth::guard('locksmith')->logout();
          return redirect()->route('locksmith.login')
            ->with('error', 'Your account has been rejected. Contact support for more information.');

        case 'deactivated':
          // Reactivate the account
          $user->status = 'approved';
          $user->save();

          // Set welcome back flags
          $sessionData['show_welcome_back_modal'] = true;
          $sessionData['account_reactivated'] = true;
          break;
      }

      // Store all session data and redirect
      Session::put($sessionData);
      return redirect()->route('locksmith.dashboard');
    }

    return redirect()->route('locksmith.login')->with('error', 'Invalid credentials.');
  }

  public function logout(Request $request)
  {
    logger('Before Logout From Locksmith controller - Session Data:', Session::all());

    Auth::guard('locksmith')->logout();
    // Session::flush();
    // Remove locksmith-specific session data
    Session::forget('locksmith_logged_in');
    Session::forget('locksmith_id');
    Session::forget('locksmith_name');
    Session::forget('locksmith_email');

    logger('After Logout From Locksmith controller - Session Data:', Session::all());

    $request->session()->regenerateToken();
    return redirect()->route('locksmith.login')->with('success', 'Logged out successfully.');
  }
}
