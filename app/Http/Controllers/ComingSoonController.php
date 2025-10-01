<?php

namespace App\Http\Controllers;

use App\Services\PageCounterService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComingSoonController extends Controller
{
    protected $pageCounterService;

    public function __construct(PageCounterService $pageCounterService)
    {
        $this->pageCounterService = $pageCounterService;
    }

    public function index()
    {
        // Increment the counter for the coming soon page
        $pageVisits = $this->pageCounterService->increment('comingsoon');

        // Check if admin is logged in
        if (Auth::guard('admin')->check()) {
            return redirect()->route('dashboard-analytics'); // Redirect to admin dashboard
        }

        // Check if locksmith is logged in and has completed profile
        if (
            Auth::guard('locksmith')->check() &&
            Auth::guard('locksmith')->user()->role === 'locksmith' &&
            Auth::guard('locksmith')->user()->profile_completed
        ) {
            return redirect()->route('locksmith.dashboard'); // Redirect to locksmith dashboard
        }

        // Show coming soon page for all others
        return view('content.landing-page.landing', compact('pageVisits'));
    }


    public function support(){

        return view('content.landing-page.support');
    }

    public function saveEmail(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:email_subscribers,email',
        ]);

        // Save the email to the database
        // This depends on your existing implementation

        return back()->with('success', 'Thank you for subscribing! We will notify you when we launch.');
    }

    public function delete_page(){
        return view('content.landing-page.delete-page');
    }
}
