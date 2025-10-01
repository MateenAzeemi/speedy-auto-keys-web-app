<?php

namespace App\Http\Controllers;

use App\Mail\LocksmithApprovedMail;
use App\Models\Appointment;
use App\Models\LocksmithProfile;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function index()
{
   

    // Fetch appointments for the locksmith with related orders
    $appointments = Appointment::with('order')->orderBy('created_at', 'desc')->get();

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
        }) ;
    })->take(7); // Last 7 days

    $serviceChargesByWeek = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-W');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) ;
    })->take(4); // Last 4 weeks

    $serviceChargesByMonth = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y-m');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) ;
    })->take(6); // Last 6 months

    $serviceChargesByYear = $appointments->groupBy(function ($appointment) {
        return $appointment->created_at->format('Y');
    })->map(function ($group) {
        return $group->sum(function ($appointment) {
            return $appointment->order ? $appointment->order->service_charge : 0;
        }) ;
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

    // User Management
    public function users()
    {
        $users = User::whereNotIn('role', ['admin', 'locksmith'])->get();
        return view('content.admin.customers.view-customers', compact('users'));
    }

    public function create()
    {
        return view('content.admin.customers.create-customers');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
            'role' => 'required|in:user,locksmith,admin',
            'phone_number' => 'required|string|max:20',
             'secondary_phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
        ]);

        $status = ($request->role === 'user') ? 'approved' : 'pending';

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => $status,
            'phone_number' => $request->phone_number,
            'secondary_phone_number' => $request->secondary_phone_number,
            'address' => $request->address,
        ]);

        return redirect()->route('admin.customers.view')->with('success', 'User created successfully.');
    }


    public function edit($id)
    {
        $customer = User::findOrFail($id);
        return view('content.admin.customers.edit-customers', compact('customer'));
    }

    public function update(Request $request, $id)
    {
        $customer = User::findOrFail($id);

        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'role' => 'required|in:user,locksmith,admin',
            'address' => 'nullable|string',
            'phone_number' => 'nullable|numeric',
             'secondary_phone_number' => 'nullable|numeric'
        ]);

        $customer->name = $request->name;
        $customer->email = $request->email;
        if ($request->filled('password')) {
            $customer->password = bcrypt($request->password);
        }
        $customer->role = $request->role;
        $customer->address = $request->address;
        $customer->phone_number = $request->phone_number;
        $customer->secondary_phone_number = $request->secondary_phone_number;
        $customer->save();

        return redirect()->route('admin.customers.view')->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        $customer = User::findOrFail($id);
        $customer->delete();

        return redirect()->route('admin.customers.view')->with('success', 'User deleted successfully.');
    }

    //LockSmith Management

    public function showLocksmithProfile($id)
    {
        // Fetch the locksmith by ID and ensure they have the 'locksmith' role
        $locksmith = User::where('id', $id)
            ->where('role', 'locksmith')
            ->with('locksmithProfile')
            ->first();

        // $locksmithProfile = LocksmithProfile::where('user_id', $locksmith->id)->first();
        // Log::info('Locksmith' . $locksmith->locksmithProfile->contact_name);

        // Debugging - check if data is actually retrieved
        if (!$locksmith) {
            return redirect()->route('admin.locksmith.view')->with('error', 'Locksmith not found.');
        }

        if (!$locksmith->locksmithProfile) {
            // Create an empty profile object if none exists (to avoid errors in the view)
            $locksmith->locksmithProfile = new LocksmithProfile();
        }

        // Check if availability_schedule exists and is valid JSON
        if (!empty($locksmith->locksmithProfile->availability_schedule)) {
            $workingHours = json_decode($locksmith->locksmithProfile->availability_schedule, true);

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
            $locksmith->locksmithProfile->availability_schedule = $workingHours;
        }

        // Pass both locksmith and locksmithProfile to the view
        return view('content.admin.locksmith.view-profile', [
            'locksmith' => $locksmith,
            'locksmithProfile' => $locksmith->locksmithProfile
        ]);
    }

    public function editProfile($id)
    {
        if (Auth::check()) {
            $locksmithProfile = LocksmithProfile::where('id', $id)->first();

            if (!$locksmithProfile) {
                return redirect()->route('admin.locksmith.view')->with('error', 'Profile not found.');
            }

            // Allow access if the user is an admin or the owner of the profile
            if (Auth::user()->role === 'admin' || Auth::id() === $locksmithProfile->user_id) {
               $products = Product::select('vehicle_make', 'vehicle_model', 'vehicle_year')->get();
                $serviceArea = json_decode($locksmithProfile->service_area, true);
                $pricingConfig = json_decode($locksmithProfile->pricing_config, true);
                $availabilitySchedule = json_decode($locksmithProfile->availability_schedule, true);

                // Reorganize the schedule data
                $reorganizedSchedule = [];
                foreach ($availabilitySchedule as $index => $schedule) {
                    if ($index % 3 == 0) {
                        $reorganizedSchedule[] = [
                            'day' => $schedule['day'],
                            'start' => $availabilitySchedule[$index + 1]['start'] ?? '',
                            'end' => $availabilitySchedule[$index + 2]['end'] ?? '',
                        ];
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

                return view('content.admin.locksmith.edit-profile', compact(
                    'locksmithProfile',
                    'serviceArea',
                    'pricingConfig',
                    'availabilitySchedule',
                    'reorganizedSchedule',
                    'products'
                ));
            }

            return redirect()->route('admin.locksmith.view')->with('error', 'You are not authorized to edit this profile.');
        }

        return redirect()->route('locksmith.login')->with('error', 'You must be logged in.');
    }


    public function updateProfile(Request $request, $id)
    {
        $userId = Auth::id();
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
             'pricing_config.additional_charges' => 'nullable|numeric|min:0',
            'availability_schedule' => 'required|array',
            'rating' => 'required|numeric|min:0|max:5',
            'contact_name' => 'required|string|max:255',
            'business_name' => 'required|string|max:255',
            'business_address' => 'required|string|max:255',
            'business_phone' => 'required|string|max:20',
            'years_in_business' => 'required|integer|min:0',
            'drivers_license' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'retail_sales_certificate' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $locksmithProfile = LocksmithProfile::where('id', $id)->first();

        if (!$locksmithProfile) {
            return redirect()->route('admin.locksmith.view')->with('error', 'Profile not found.');
        }

        // Validate ZIP codes
        $zipCodes = preg_split('/[\s,]+/', $request->service_area);
        $zipCodes = array_filter($zipCodes, function ($zip) {
            return is_numeric($zip) && strlen($zip) === 5; // Ensure 5-digit zip codes
        });
        $zipCodes = array_unique($zipCodes);

        // Check if any of these zip codes are already taken by another locksmith
        // Get current user's existing ZIPs
        $currentUserZips = explode(',', $locksmithProfile->service_area);
        $currentUserZips = array_map('trim', $currentUserZips);

        $conflictingZip = null;

        foreach ($zipCodes as $zip) {
            $isUsedByOthers = LocksmithProfile::where('user_id', '!=', $userId)
                ->where('service_area', 'LIKE', "%$zip%")
                ->exists();

            if ($isUsedByOthers && !in_array($zip, $currentUserZips)) {
                $conflictingZip = $zip;
                break;
            }
        }

        if ($conflictingZip) {
            return back()->withErrors([
                'service_area' => "The ZIP code $conflictingZip is already taken by another locksmith."
            ]);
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
             'additional_charges' => $request->pricing_config['additional_charges'] ?? 0,
            'akl_upcharge' => $request->pricing_config['akl_upcharge'] ?? 0,
            'exceptions' => $request->pricing_config['exceptions'] ?? [],
        ];

        $serviceArea = implode(',', $zipCodes);

        // Update profile
        $locksmithProfile->update([
            'contact_name' => $request->contact_name,
            'business_name' => $request->business_name,
            'business_address' => $request->business_address,
            'business_phone' => $request->business_phone,
            'years_in_business' => $request->years_in_business,
            'service_area' => $serviceArea,
            'pricing_config' => json_encode($pricingConfig),
            'website_url' => $request->website_url,
            'availability_schedule' => json_encode($request->availability_schedule),
            'rating' => $request->rating,
            'is_local' => $request->service_radius <= 30, // Adjusted to use numeric comparison
        ]);

        return redirect()->route('admin.locksmith.view')->with('success', 'Profile updated successfully.');
    }
    public function locksmith(Request $request)
    {
        $query = User::where('role', 'locksmith')
            ->where('profile_completed', 1)
            ->with('locksmithProfile');

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone_number', 'like', "%{$search}%")
                    ->orWhereHas('locksmithProfile', function ($q) use ($search) {
                        $q->where('service_area', 'like', "%{$search}%"); // Searching in service area
                    });
            });
        }

        $locksmiths = $query->get();

         $deposit=Auth::user()->deposit;
 

        return view('content.admin.locksmith.view-locksmith', compact('locksmiths','deposit'));
    }


     public function updateDeposit(Request $request)
{
    $user = Auth::user();

    if ($request->filled('deposit')) {
        $user->deposit = $request->deposit;
        $user->save();

        return redirect()->back()->with('success', 'Deposit updated successfully.');
    }

    return redirect()->back()->with('warning', 'Deposit was not updated because the value was empty.');
}

    public function approveLocksmith($id)
    {
        $locksmith = User::findOrFail($id);

        if ($locksmith->role === 'locksmith' && $locksmith->status !== 'approved' && $locksmith->profile_completed) {
            $locksmith->status = 'approved';
            $locksmith->save();

            // Send approval email
            Mail::to($locksmith->email)->send(new LocksmithApprovedMail($locksmith));

            return redirect()->route('admin.locksmith.view')->with('success', 'Locksmith approved successfully. Notification email sent.');
        }

        return redirect()->route('admin.locksmith.view')->with('error', 'Locksmith already approved or invalid role.');
    }

    public function editLockSmith($id)
    {
        $locksmith = User::where('role', 'locksmith')->findOrFail($id);
        return view('content.admin.locksmith.edit-locksmith', compact('locksmith'));
    }

    public function updateLocksmith(Request $request, $id)
    {
        $locksmith = User::where('role', 'locksmith')->findOrFail($id);

        $request->validate([
            'name' => 'nullable|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:6',
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'status' => 'required|in:pending,approved,rejected',
            'service_area' => 'nullable|string|max:255' // Validating service area
        ]);

        // Update user fields
        $locksmith->name = $request->name;
        $locksmith->email = $request->email;
        if ($request->filled('password')) {
            $locksmith->password = Hash::make($request->password);
        }
        $locksmith->phone_number = $request->phone_number;
        $locksmith->address = $request->address;
        $locksmith->status = $request->status;
        $locksmith->save();

        // Update or Create Locksmith Profile
        if ($locksmith->locksmithProfile) {
            $locksmith->locksmithProfile->service_area = $request->service_area;
            $locksmith->locksmithProfile->save();
        } else {
            $locksmith->locksmithProfile()->create([
                'service_area' => $request->service_area,
            ]);
        }

        return redirect()->route('admin.locksmith.view')->with('success', 'Locksmith updated successfully.');
    }

    public function destroyLocksmith($id)
    {
        $locksmith = User::findOrFail($id);

        // Delete associated locksmith profile
        $locksmithProfile = LocksmithProfile::where('user_id', $id)->first();
        if ($locksmithProfile) {
            // Delete stored files if any
            if ($locksmithProfile->owner_drivers_license) {
                Storage::disk('public')->delete($locksmithProfile->owner_drivers_license);
            }
            if ($locksmithProfile->retail_sales_certificate) {
                Storage::disk('public')->delete($locksmithProfile->retail_sales_certificate);
            }

            $locksmithProfile->delete();
        }

        $locksmith->delete();

        return redirect()->route('admin.locksmith.view')->with('success', 'Locksmith and profile deleted successfully.');
    }

}
