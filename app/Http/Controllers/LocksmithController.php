<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\LocksmithProfile;
use App\Models\Order;
use App\Models\Payout;
use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Support\Facades\Session;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class LocksmithController extends Controller
{

public function index()
{
    $locksmithProfileId = Auth::user()->locksmithProfile->id ?? null;

    if (!$locksmithProfileId) {
        return redirect()->route('dashboard')->with('error', 'No locksmith profile found.');
    }

    // Fetch appointments for the locksmith with related orders
    $appointments = Appointment::where('locksmith_id', $locksmithProfileId)
        ->with('order') // Eager load the order relationship
        ->orderBy('created_at', 'desc')
        ->get();

    // Analytics: Number of appointments by day/week/month/year
    $appointmentsByDay = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-m-d');
    })->map->count()->take(7); // Last 7 days

    $appointmentsByWeek = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-W');
    })->map->count()->take(4); // Last 4 weeks

    $appointmentsByMonth = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-m');
    })->map->count()->take(6); // Last 6 months

    $appointmentsByYear = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y');
    })->map->count()->take(3); // Last 3 years

    // Analytics: Total service charges (adjusted for $19 deposit) by day/week/month/year
    $serviceChargesByDay = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-m-d');
    })->map(function ($group) {
        // Sum service_charge from related orders, subtract $19 per appointment
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) - ($group->count() * 19);
    })->take(7); // Last 7 days

    $serviceChargesByWeek = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-W');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) - ($group->count() * 19);
    })->take(4); // Last 4 weeks

    $serviceChargesByMonth = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-m');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) - ($group->count() * 19);
    })->take(6); // Last 6 months

    $serviceChargesByYear = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) - ($group->count() * 19);
    })->take(3); // Last 3 years

    return view('content.dashboard.dashboards-analytics', compact(
        'appointments',
        'appointmentsByDay',
        'appointmentsByWeek',
        'appointmentsByMonth',
        'appointmentsByYear',
        'serviceChargesByDay',
        'serviceChargesByWeek',
        'serviceChargesByMonth',
        'serviceChargesByYear'
    ));
}


  public function showRegistrationForm()
  {
    $session = Auth::guard('locksmith')->check() && Auth::guard('locksmith')->user()->role === 'locksmith' && Auth::guard('locksmith')->user()->profile_completed;
    if ($session) {
      // If the user is a locksmith and the profile is completed, redirect to the dashboard
      return redirect()->route('locksmith.dashboard');
    }
    return view('content.locksmith.authentications.auth-register-basic');
  }

  public function showChangePasswordForm()
  {
    return view('content.locksmith.profile.change-password');
  }
  public function updatePassword(Request $request)
  {
    if (Auth::check() && Auth::user()->role === 'locksmith') {
      $locksmith = Auth::user(); // The authenticated locksmith user


      $request->validate([
        'password' => 'required|min:8|confirmed',
      ]);

      $locksmith->password = Hash::make($request->password);
      $locksmith->save();

      return redirect()->route('locksmith.dashboard')->with('success', 'Password updated successfully.');
    } else {
      return redirect()->route('unauthorized');
    }
  }

  public function register(Request $request)
  {
    $request->validate([
      'name' => 'nullable|string|max:255',
      'email' => 'required|string|email|max:255|unique:users',
      'phone_number' => 'nullable|string|max:15',
      'company_name' => 'nullable|string|max:255',
      'address' => 'nullable|string|max:500',
      'password' => 'required|string|min:8|confirmed',
      'terms' => 'accepted',
    ]);

    $status = 'pending';

    // Create the locksmith user
    $user = User::create([
      'name' => $request->name,
      'email' => $request->email,
      'password' => Hash::make($request->password),
      'role' => 'locksmith',
      'status' => $status, // Locksmith requires admin approval
      'profile_completed' => false,
    ]);

    session([
      'locksmith_user_id' => $user->id,
      'locksmith_email' => $user->email,
      'show_welcome_modal' => true
    ]);
    // return redirect()->route('locksmith.profile.create')
    return redirect()->route('locksmith.profile.create')
      ->with('success', 'Once you submit your profile, please allow 48 hours for an emailed response. Your profile will automatically be activated, unless we have questions, in which case we will contact you ASAP. <a href="mailto:CustomerService@SpeedyAutoKeys.com" class="btn btn-primary-edit btn-sm">EMAIL US</a>')
      ->with('email', $request->email);

    // return response()->json([
    //   'success' => true,
    //   'message' => 'Once you submit your profile, please allow 48 hours for an emailed response. Your profile will automatically be activated, unless we have questions, in which case we will contact you ASAP.',
    //   'email' => $request->email
    // ]);
  }

  // When redirecting from the `welcome` page
  public function storeEmailInSession(Request $request)
  {
    session(['email' => $request->email]);

    return redirect()->route('locksmith.profile.create');
  }

  public function showWelcomePage()
  {
    if (!session('locksmith_user_id')) {
      return redirect()->route('locksmith.register')
        ->with('error', 'Please register first.');
    }

    return view('content.locksmith.welcome.welcome');
  }

  public function profile()
  {
    // Check if user is a locksmith
    if (Auth::check() && Auth::user()->role === 'locksmith') {
      // Get the locksmith profile for the authenticated user
      $locksmithProfile = LocksmithProfile::where('user_id', Auth::id())->first();

      // Check if profile exists
      if ($locksmithProfile) {
        // Decode JSON if working_hours exists and is valid JSON
        if (!empty($locksmithProfile->availability_schedule)) {
          $workingHours = json_decode($locksmithProfile->availability_schedule, true);

          // Check if JSON decoding was successful
          if (is_array($workingHours)) {
            foreach ($workingHours as &$timeSlot) {
              if (isset($timeSlot['start']) && isset($timeSlot['end'])) {
                try {
                  $timeSlot['start'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['start'])->format('h:i A');
                  $timeSlot['end'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['end'])->format('h:i A');
                } catch (\Exception $e) {
                  // Handle parsing errors
                  $timeSlot['start'] = 'Invalid Time';
                  $timeSlot['end'] = 'Invalid Time';
                }
              }
            }
          }

          // Assign the formatted working hours back
          $locksmithProfile->availability_schedule = $workingHours;
        }
        return view('content.locksmith.profile.view-profile', compact('locksmithProfile'));
      } else {
        // Return a message indicating no profile found
        return view('content.locksmith.profile.create-profile')->with('error', 'You do not have a profile yet. Please complete your profile.');
      }
    }

    // Redirect if the user is not a locksmith
    return redirect()->route('locksmith.login')->with('error', 'You are not authorized to view this page.');
  }

  public function create()
  {
    // Retrieve the user ID from the session
    $userId = Session::get('locksmith_user_id');

    // Ensure the user ID is valid
    if (!$userId) {
      return redirect()->route('locksmith.login')->with('error', 'You must log in to create a profile.');
    }

    $email = session('locksmith_email');
    if (!$email) {
      return redirect()->route('locksmith.register')
        ->with('error', 'Email not found. Please register again.');
    }

    $showWelcomeModal = session('show_welcome_modal', false) ? '1' : '0';

   $products = Product::select('vehicle_make', 'vehicle_model', 'vehicle_year')->get();

    // Clear the flag to prevent showing the modal on refresh
    // session()->forget('show_welcome_modal');

    // Pass the user ID to the view
    return view('content.locksmith.profile.create-profile', [
      'userId' => $userId,
      'email' => $email,
      'showWelcomeModal' => $showWelcomeModal,
      'products' => $products,
    ]);
  }

  public function store(Request $request)
  {
    $userId = session('locksmith_user_id');

    $request->validate([
      'service_area' => 'required|string',
      'pricing_config' => 'required|array',
      'website_url' => 'nullable|url|max:255',
      'pricing_config.default_flat_charge' => 'required|numeric|min:0',
      'pricing_config.exceptions' => 'nullable|array',
      'pricing_config.exceptions.*.make' => 'nullable|string|max:50',
      'pricing_config.exceptions.*.price' => 'nullable|numeric|min:0',
      'pricing_config.exceptions.*.exclude' => 'nullable|boolean',
      'pricing_config.akl_upcharge' => 'nullable|numeric|min:0',
      'availability_schedule' => 'required|array',
     'pricing_config.additional_charges' => 'nullable|numeric|min:0',

      'contact_name' => 'required|string|max:255',
      'business_name' => 'required|string|max:255',
      'business_address' => 'required|string|max:255',
      'business_phone' => 'required|string|max:20',
      'years_in_business' => 'required|integer|min:0',
      'drivers_license' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
      'retail_sales_certificate' => 'required|file|mimes:jpg,jpeg,png,pdf|max:2048',
       'notification_email' => 'nullable|email|max:255',
    ]);

    $zipCodes = preg_split('/[\s,]+/', $request->service_area);
    $zipCodes = array_filter($zipCodes, function ($zip) {
      return is_numeric($zip) && strlen($zip) === 5; // Ensure 5-digit zip codes
    });
    $zipCodes = array_unique($zipCodes);

    // Check if any of these zip codes are already taken by another locksmith
    $existingZips = LocksmithProfile::where('user_id', '!=', $userId)
      ->where(function ($query) use ($zipCodes) {
        foreach ($zipCodes as $zip) {
          $query->orWhere('service_area', 'LIKE', "%$zip%");
        }
      })
      ->exists();

    if ($existingZips) {
      return back()->withErrors(['service_area' => 'One or more of these zip codes is already taken by another locksmith.']);
    }

    $serviceRadius = $request->service_radius;
    $isLocal = $serviceRadius <= 30; // Considered local if 30 miles or less

    $driversLicensePath = $request->file('drivers_license')->store('locksmith_documents', 'public');
    $retailSalesCertificatePath = $request->file('retail_sales_certificate')->store('locksmith_documents', 'public');

    // Store pricing config with new fields
    $pricingConfig = [
      'default_flat_charge' => $request->pricing_config['default_flat_charge'],
      'akl_upcharge' => $request->pricing_config['akl_upcharge'] ?? 0,
      'exceptions' => $request->pricing_config['exceptions'] ?? [],
      'additional_charges' => $request->pricing_config['additional_charges'] ?? 0,
    ];

    $serviceArea = implode(',', $zipCodes);

    // Create or update locksmith profile
    LocksmithProfile::updateOrCreate(
      ['user_id' => $userId],
      [
        'contact_name' => $request->contact_name,
         'notification_email' => $request->notification_email,
        'business_name' => $request->business_name,
        'business_address' => $request->business_address,
        'business_phone' => $request->business_phone,
        'years_in_business' => $request->years_in_business,
        'owner_drivers_license' => $driversLicensePath,
        'retail_sales_certificate' => $retailSalesCertificatePath,
        'service_area' => $serviceArea,
        'pricing_config' => json_encode($pricingConfig),
        'website_url' => $request->website_url,
        'availability_schedule' => json_encode($request->availability_schedule),
       
        'is_local' => $isLocal,
      ]
    );

    User::where('id', $userId)->update(['profile_completed' => true]);
    session()->forget(['locksmith_user_id', 'locksmith_email']);

    return redirect()->route('locksmith.login')->with('success', 'Profile created successfully.');
  }

  public function editProfile($id)
  {
    if (Auth::check() && Auth::user()->role === 'locksmith') {
      $locksmithProfile = LocksmithProfile::where('user_id', Auth::id())
        ->where('id', $id)
        ->first();

      if ($locksmithProfile) {
        $serviceArea = json_decode($locksmithProfile->service_area, true);
        $pricingConfig = json_decode($locksmithProfile->pricing_config, true);
        $availabilitySchedule = json_decode($locksmithProfile->availability_schedule, true);

        // Reorganize the data into a more logical format
        $reorganizedSchedule = [];
        if(!empty($availabilitySchedule)){
        foreach ($availabilitySchedule as $index => $schedule) {
          if ($index % 3 == 0) {
            $reorganizedSchedule[] = [
              'day' => $schedule['day'],
              'start' => $availabilitySchedule[$index + 1]['start'] ?? '',
              'end' => $availabilitySchedule[$index + 2]['end'] ?? '',
            ];
          }
        }
      }
        $pricingConfig = array_merge([
          'standard_travel_charge' => 90,
          'extended_travel_charge' => 120,
          'max_standard_distance' => 30,
          // 'keycode_pin_required_charge' => 75,
          'standard_programming_charge' => 75,
          'on_board_circle_plus_programming' => 20,
        ], $pricingConfig);

      $products = Product::select('vehicle_make', 'vehicle_model', 'vehicle_year')->get();

        return view('content.locksmith.profile.edit-profile', compact(
          'locksmithProfile',
          'serviceArea',
          'pricingConfig',
          'availabilitySchedule',
          'reorganizedSchedule',
          'products'
        ));
      } else {
        return redirect()->route('locksmith.profile.view')->with('error', 'Profile not found.');
      }
    }

    return redirect()->route('locksmith.login')->with('error', 'You are not authorized to edit this page.');
  }

  public function updateProfile(Request $request, $id)
  {
    $userId = Auth::id();
    $request->validate([
      'service_area' => 'required|string',
      'pricing_config' => 'required|array',
      'website_url' => 'nullable|url|max:255',
        'notification_email' => 'nullable|email|max:255',
      'pricing_config.default_flat_charge' => 'required|numeric|min:0',
      'pricing_config.exceptions' => 'nullable|array',
      'pricing_config.exceptions.*.make' => 'nullable|string|max:50',
      'pricing_config.exceptions.*.price' => 'nullable|numeric|min:0',
      'pricing_config.exceptions.*.exclude' => 'nullable|boolean',
      'pricing_config.akl_upcharge' => 'nullable|numeric|min:0',
      'availability_schedule' => 'required|array',
     'pricing_config.additional_charges' => 'nullable|numeric|min:0',
      'contact_name' => 'required|string|max:255',
      'business_name' => 'required|string|max:255',
      'business_address' => 'required|string|max:255',
      'business_phone' => 'required|string|max:20',
      'years_in_business' => 'required|integer|min:0',
      'owner_drivers_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
      'retail_sales_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
    ]);

    $locksmithProfile = LocksmithProfile::where('user_id', $userId)->where('id', $id)->first();

    if (!$locksmithProfile) {
      return redirect()->route('locksmith.profile.view')->with('error', 'Profile not found.');
    }

    // Validate ZIP codes
    $zipCodes = preg_split('/[\s,]+/', $request->service_area);
    $zipCodes = array_filter($zipCodes, function ($zip) {
      return is_numeric($zip) && strlen($zip) === 5; // Ensure 5-digit zip codes
    });
    $zipCodes = array_unique($zipCodes);

    // Check if any of these zip codes are already taken by another locksmith
    $existingZips = LocksmithProfile::where('user_id', '!=', $userId)
      ->where(function ($query) use ($zipCodes) {
        foreach ($zipCodes as $zip) {
          $query->orWhere('service_area', 'LIKE', "%$zip%");
        }
      })
      ->exists();

    if ($existingZips) {
      return back()->withErrors(['service_area' => 'One or more of these zip codes is already taken by another locksmith.']);
    }


    // Handle file uploads
    if ($request->hasFile('drivers_license')) {
      if ($locksmithProfile->owner_drivers_license) {
        Storage::disk('public')->delete($locksmithProfile->owner_drivers_license);
      }
      $locksmithProfile->owner_drivers_license = $request->file('drivers_license')->store('locksmith_documents', 'public');
    }

    if ($request->hasFile('retail_sales_certificate')) {
      if ($locksmithProfile->retail_sales_certificate) {
        Storage::disk('public')->delete($locksmithProfile->retail_sales_certificate);
      }
      $locksmithProfile->retail_sales_certificate = $request->file('retail_sales_certificate')->store('locksmith_documents', 'public');
    }

    // Update pricing config
    $pricingConfig = [
      'default_flat_charge' => $request->pricing_config['default_flat_charge'],
      'akl_upcharge' => $request->pricing_config['akl_upcharge'] ?? 0,
      'exceptions' => $request->pricing_config['exceptions'] ?? [],
      'additional_charges' => $request->pricing_config['additional_charges'] ?? 0,
    ];

    $serviceArea = implode(',', $zipCodes);

    // Update profile
   $updateData = [
    'notification_email' => $request->notification_email,
    'contact_name' => $request->contact_name,
    'business_name' => $request->business_name,
    'business_address' => $request->business_address,
    'business_phone' => $request->business_phone,
    'years_in_business' => $request->years_in_business,
    'service_area' => $serviceArea,
    'pricing_config' => json_encode($pricingConfig),
    'website_url' => $request->website_url,
    'availability_schedule' => json_encode($request->availability_schedule),
    'is_local' => $request->service_radius <= 30, // numeric comparison
];

// Only add rating if it’s provided
if (!empty($request->rating)) {
    $updateData['rating'] = $request->rating;
}

$locksmithProfile->update($updateData);


    return redirect()->route('locksmith.profile.view')->with('success', 'Profile updated successfully.');
  }

  public function transactions()
  {
    try {
      $locksmithId = Auth::id();

      // Get all transactions for the locksmith
      $transactions = Transaction::where('recipient_id', $locksmithId)
        ->orderBy('created_at', 'desc')
        ->get();

      // Filter transactions where payment is completed (regardless of payout status)
      $paidTransactions = $transactions->where('payment_status', 'paid');

      // Calculate total earnings from all paid transactions (even if some have already been paid out)
      $totalEarnings = $paidTransactions->sum(fn($t) => $t->amount - $t->commission_fee);

      // Calculate available balance for payout (excluding already completed payouts)
      $availableForPayout = $paidTransactions
        ->whereIn('payout_status', ['pending', 'failed'])
        ->sum(fn($t) => $t->amount - $t->commission_fee);

      // Fetch latest payout request
      $latestPayout = Payout::where('locksmith_id', $locksmithId)
        ->whereIn('status', ['pending', 'failed'])
        ->latest()
        ->first();

      return view('content.locksmith.transaction.transactionHistory', [
        'transactions' => $transactions,
        'netEarnings' => $availableForPayout, // Show only the available balance
        'totalEarnings' => $totalEarnings, // Show total earnings for reference
        'latestPayout' => $latestPayout,
        'canRequestPayout' => $availableForPayout >= 50 && (!$latestPayout),
      ]);
    } catch (\Exception $e) {
      return view('content.locksmith.transaction.transactionHistory', [
        'transactions' => collect([]),
        'error' => $e->getMessage(),
        'netEarnings' => 0,
        'totalEarnings' => 0,
        'latestPayout' => null,
        'canRequestPayout' => false,
      ]);
    }
  }

  public function showDeactivateForm()
  {
    return view('content.locksmith.profile.deactivate-account');
  }

  public function deactivateAccount(Request $request)
  {
    $validator = Validator::make($request->all(), [
      'password' => 'required|current_password',
    ]);

    if ($validator->fails()) {
      return response()->json([
        'success' => false,
        'message' => 'The provided password is incorrect.'
      ], 422);
    }

    $user = Auth::user();

    // Update user status to 'deactivated'
    $user->status = 'deactivated';
    $user->save();

    // Logout the user
    Auth::logout();

    return redirect('/')->with('success', 'Your account has been deactivated successfully.');
  }
}
