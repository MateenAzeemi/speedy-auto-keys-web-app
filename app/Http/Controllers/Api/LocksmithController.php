<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LocksmithProfile;
use App\Models\User;
use Illuminate\Http\Request;

class LocksmithController extends Controller
{
    public function getAllLocksmiths(Request $request)
    {
        try {
            // Get all locksmith profiles with their associated user data
            $locksmiths = LocksmithProfile::with('user')
                ->whereHas('user', function ($query) {
                    $query->where('role', 'locksmith')->where('status', 'approved')
                        ->where('profile_completed', true);
                })
                ->get()
                ->map(function ($profile) {
                    // Format the availability schedule if it exists
                    $availability = [];
                    if (!empty($profile->availability_schedule)) {
                        $availability = json_decode($profile->availability_schedule, true);
                        if (is_array($availability)) {
                            foreach ($availability as &$timeSlot) {
                                if (isset($timeSlot['start']) && isset($timeSlot['end'])) {
                                    try {
                                        $timeSlot['start'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['start'])->format('h:i A');
                                        $timeSlot['end'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['end'])->format('h:i A');
                                    } catch (\Exception $e) {
                                        $timeSlot['start'] = 'Invalid Time';
                                        $timeSlot['end'] = 'Invalid Time';
                                    }
                                }
                            }
                        }
                    }

                    // Format pricing config if it exists
                    $pricingConfig = [];
                    if (!empty($profile->pricing_config)) {
                        $pricingConfig = json_decode($profile->pricing_config, true);
                    }

                    return [
                        'id' => $profile->id,
                        'user_id' => $profile->user_id,
                        'contact_name' => $profile->contact_name,
                        'business_name' => $profile->business_name,
                        'business_phone' => $profile->business_phone,
                        'service_area' => json_decode($profile->service_area),
                        'service_radius' => $profile->service_radius,
                        'rating' => $profile->rating,
                        'availability_schedule' => $availability,
                        'pricing_config' => $pricingConfig,
                        'is_local' => $profile->is_local,
                        'created_at' => $profile->created_at,
                        'updated_at' => $profile->updated_at
                    ];
                });

            return response()->json([
                'success' => true,
                'data' => $locksmiths,
                'message' => 'Locksmiths retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve locksmiths',
                'error' => $e->getMessage()
            ], 500);
        }
    }

  public function getLocksmithsByZipCode(Request $request)
{
    try {
        $request->validate([
            'zip_code' => 'required|numeric|digits:5',
            'make'     => 'required|string',
            'model'    => 'nullable|string',
            'year'     => 'nullable|string',
        ]);

        $zipCode = $request->zip_code;
        $make    = strtoupper($request->make);  // normalize for match
        $model   = $request->model ? strtoupper($request->model) : null;
        $year    = $request->year;

        $admin_data = User::where('role', 'admin')->first();
        $deposit    = $admin_data->deposit ?? 0;

        $locksmiths = LocksmithProfile::with('user')
            ->whereHas('user', function ($query) {
                $query->where('role', 'locksmith')
                      ->where('status', 'approved')
                      ->where('profile_completed', true);
            })
            ->where(function ($query) use ($zipCode) {
                $query->where('service_area', 'LIKE', '%' . $zipCode . '%')
                      ->orWhere('service_area', 'LIKE', '%"' . $zipCode . '"%');
            })
            ->get()
            ->filter(function ($profile) use ($make, $model, $year) {
                $pricingConfig = json_decode($profile->pricing_config, true);

                // If no exceptions, locksmith supports all makes/models/years
                if (!isset($pricingConfig['exceptions']) || !is_array($pricingConfig['exceptions'])) {
                    return true;
                }

                foreach ($pricingConfig['exceptions'] as $exception) {
                    $exceptionMake  = strtoupper($exception['make'] ?? '');
                    $exceptionModel = strtoupper($exception['model'] ?? '');
                    $exceptionYear  = $exception['year'] ?? '';

                    // Match by Make
                    if ($exceptionMake === $make) {
                        // Match by Model if provided (skip if "all")
                        if ($model && $exceptionModel !== 'ALL' && $exceptionModel !== $model) {
                            continue;
                        }

                        // Match by Year if provided (skip if "all")
                        if ($year && $exceptionYear !== 'all') {
                            // Some exceptions may have comma-separated years → split them
                            $years = collect(explode(',', $exceptionYear))
                                ->map(fn($y) => trim($y))
                                ->filter()
                                ->toArray();

                            if (!in_array($year, $years)) {
                                continue; // year not matched, try next exception
                            }
                        }

                        // If excluded, locksmith doesn’t support it
                        if (!empty($exception['exclude']) && $exception['exclude'] == '1') {
                            return false;
                        }

                        // Found matching exception → support allowed
                        return true;
                    }
                }

                // If make/model/year never matched → support
                return true;
            })
            ->map(function ($profile) {
                // Build availability
                $availability = [];
                if (!empty($profile->availability_schedule)) {
                    $rawAvailability = json_decode($profile->availability_schedule, true);
                    if (is_array($rawAvailability)) {
                        $temp = [];
                        foreach ($rawAvailability as $item) {
                            if (isset($item['day'])) {
                                $temp['day'] = $item['day'];
                            } elseif (isset($item['start'])) {
                                $temp['start'] = \Carbon\Carbon::createFromFormat('H:i', $item['start'])->format('h:i A');
                            } elseif (isset($item['end'])) {
                                $temp['end'] = \Carbon\Carbon::createFromFormat('H:i', $item['end'])->format('h:i A');
                                if (isset($temp['day'], $temp['start'], $temp['end'])) {
                                    $availability[] = $temp;
                                    $temp = [];
                                }
                            }
                        }
                    }
                }

                $pricingConfig = [];
                if (!empty($profile->pricing_config)) {
                    $pricingConfig = json_decode($profile->pricing_config, true);
                }

                return [
                    'id'                   => $profile->id,
                    'user_id'              => $profile->user_id,
                    'contact_name'         => $profile->contact_name,
                    'business_name'        => $profile->business_name,
                    'business_phone'       => $profile->business_phone,
                    'service_area'         => json_decode($profile->service_area),
                    'service_radius'       => $profile->service_radius,
                    'rating'               => $profile->rating,
                    'availability_schedule'=> $availability,
                    'pricing_config'       => $pricingConfig,
                    'is_local'             => $profile->is_local,
                    'created_at'           => $profile->created_at,
                    'updated_at'           => $profile->updated_at,
                ];
            })
            ->values();

        return response()->json([
            'success' => true,
            'data'    => $locksmiths,
            'deposit' => $deposit,
            'message' => "Locksmiths retrieved successfully for zip code: {$zipCode}, make: {$make}, model: {$model}, year: {$year}"
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to retrieve locksmiths',
            'error'   => $e->getMessage()
        ], 500);
    }
}

//  public function getLocksmithsByZipCode(Request $request)
//     {
//         try {
//             $request->validate([
//                 'zip_code' => 'required|numeric|digits:5',
//                 'make' => 'required|string'
//             ]);

//             $zipCode = $request->zip_code;
//             $make = strtoupper($request->make); // Normalize make for matching
//  $admin_data=User::where('role','admin')->first();
// $deposit=$admin_data->deposit;
//             $locksmiths = LocksmithProfile::with('user')
//                 ->whereHas('user', function ($query) {
//                     $query->where('role', 'locksmith')
//                         ->where('profile_completed', true);
//                 })
//                 ->where(function ($query) use ($zipCode) {
//                     $query->where('service_area', 'LIKE', '%' . $zipCode . '%')
//                         ->orWhere('service_area', 'LIKE', '%"' . $zipCode . '"%');
//                 })
//                 ->get()
//                 ->filter(function ($profile) use ($make) {
//                     $pricingConfig = json_decode($profile->pricing_config, true);

//                     // If no exceptions provided, assume they support all makes
//                     if (!isset($pricingConfig['exceptions']) || !is_array($pricingConfig['exceptions'])) {
//                         return true;
//                     }

//                     // Check if make is explicitly mentioned in exceptions
//                     foreach ($pricingConfig['exceptions'] as $exception) {
//                         if (isset($exception['make']) && strtoupper($exception['make']) === $make) {
//                             // If excluded, skip this locksmith
//                             if (isset($exception['exclude']) && $exception['exclude'] == '1') {
//                                 return false;
//                             }
//                             // If included or custom pricing, allow
//                             return true;
//                         }
//                     }

//                     // If make not mentioned in exceptions, they do NOT support it
//                     return true;
//                 })

//                 ->map(function ($profile) {
//                     $availability = [];
//                     if (!empty($profile->availability_schedule)) {
//                         $rawAvailability = json_decode($profile->availability_schedule, true);
//                         if (is_array($rawAvailability)) {
//                             $temp = [];
//                             foreach ($rawAvailability as $item) {
//                                 if (isset($item['day'])) {
//                                     $temp['day'] = $item['day'];
//                                 } elseif (isset($item['start'])) {
//                                     $temp['start'] = \Carbon\Carbon::createFromFormat('H:i', $item['start'])->format('h:i A');
//                                 } elseif (isset($item['end'])) {
//                                     $temp['end'] = \Carbon\Carbon::createFromFormat('H:i', $item['end'])->format('h:i A');
//                                     if (isset($temp['day'], $temp['start'], $temp['end'])) {
//                                         $availability[] = $temp;
//                                         $temp = [];
//                                     }
//                                 }
//                             }
//                         }
//                     }

//                     $pricingConfig = [];
//                     if (!empty($profile->pricing_config)) {
//                         $pricingConfig = json_decode($profile->pricing_config, true);
//                     }


//                     return [
//                         'id' => $profile->id,
//                         'user_id' => $profile->user_id,
//                         'contact_name' => $profile->contact_name,
//                         'business_name' => $profile->business_name,
//                         'business_phone' => $profile->business_phone,
//                         'service_area' => json_decode($profile->service_area),
//                         'service_radius' => $profile->service_radius,
//                         'rating' => $profile->rating,
//                         'availability_schedule' => $availability,
//                         'pricing_config' => $pricingConfig,
//                         'is_local' => $profile->is_local,
//                         'created_at' => $profile->created_at,
//                         'updated_at' => $profile->updated_at
//                     ];
//                 })
//                 ->values(); // reset index

//             return response()->json([
//                 'success' => true,
//                 'data' => $locksmiths,
//                  'deposit' => $deposit,
//                 'message' => 'Locksmiths retrieved successfully for zip code: ' . $zipCode . ' and make: ' . $make
//             ]);

//         } catch (\Exception $e) {
//             return response()->json([
//                 'success' => false,
//                 'message' => 'Failed to retrieve locksmiths',
//                 'error' => $e->getMessage()
//             ], 500);
//         }
//     }


    public function getLocksmithDetails($id)
    {
        try {
            $profile = LocksmithProfile::with('user')
                ->whereHas('user', function ($query) {
                    $query->where('role', 'locksmith')
                        ->where('profile_completed', true);
                })
                ->findOrFail($id);

            // Format the availability schedule if it exists
            $availability = [];
            if (!empty($profile->availability_schedule)) {
                $availability = json_decode($profile->availability_schedule, true);
                if (is_array($availability)) {
                    foreach ($availability as &$timeSlot) {
                        if (isset($timeSlot['start']) && isset($timeSlot['end'])) {
                            try {
                                $timeSlot['start'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['start'])->format('h:i A');
                                $timeSlot['end'] = \Carbon\Carbon::createFromFormat('H:i', $timeSlot['end'])->format('h:i A');
                            } catch (\Exception $e) {
                                $timeSlot['start'] = 'Invalid Time';
                                $timeSlot['end'] = 'Invalid Time';
                            }
                        }
                    }
                }
            }

            // Format pricing config if it exists
            $pricingConfig = [];
            if (!empty($profile->pricing_config)) {
                $pricingConfig = json_decode($profile->pricing_config, true);
            }

            $formattedProfile = [
                'id' => $profile->id,
                'user_id' => $profile->user_id,
                'contact_name' => $profile->contact_name,
                'business_name' => $profile->business_name,
                'business_address' => $profile->business_address,
                'business_phone' => $profile->business_phone,
                'years_in_business' => $profile->years_in_business,
                'service_area' => json_decode($profile->service_area),
                'service_radius' => $profile->service_radius,
                'rating' => $profile->rating,
                'availability_schedule' => $availability,
                'pricing_config' => $pricingConfig,
                'is_local' => $profile->is_local,
                'created_at' => $profile->created_at,
                'updated_at' => $profile->updated_at
            ];

            return response()->json([
                'success' => true,
                'data' => $formattedProfile,
                'message' => 'Locksmith details retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve locksmith details',
                'error' => $e->getMessage()
            ], 404);
        }
    }
}
