@extends('layouts.contentNavbarLayout')

@section('title', 'Locksmith Profile')
<style>
    .star-wrapper {
        position: relative;
        display: inline-block;
    }

    .star-overlay {
        position: absolute;
        top: 0;
        left: 0;
        width: var(--width, 50%);
        overflow: hidden;
        white-space: nowrap;
    }

    .bx-star {
        font-size: 24px;
        color: #ddd;
    }

    .bxs-star,
    .bxs-star-half {
        color: rgba(255, 170, 0, 0.95);
    }
</style>
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Locksmith Profile</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.locksmith.profile.edit', ['id' => $locksmithProfile->id]) }}"
                            class="btn btn-primary-edit text-white">
                            <i class="bx bx-edit-alt me-1" style="color: white !important;"></i> Edit Profiles
                        </a>
                        <a href="{{ route('dashboard-analytics') }}" class="btn btn-outline-secondary">
                            <i class="bx bx-arrow-back me-1"></i> Dashboard
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Profile Sections -->
                    <div class="row g-4">
                        <!-- Service Area -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-map text-primary me-2"></i>
                                        Service Area
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    @php
                                        $serviceAreaRaw = $locksmithProfile->service_area;
                                        $serviceAreas = is_string($serviceAreaRaw) ? explode(',', $serviceAreaRaw) : [];
                                    @endphp

                                    @if (!empty($serviceAreas) && count(array_filter($serviceAreas)) > 0)
                                        <p>Area: {{ implode(', ', $serviceAreas) }}</p>
                                    @else
                                        <p class="text-muted mb-0">No service areas specified</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Business Information -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-user text-primary me-2"></i>
                                        Business Information
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    <p><strong>Contact Name:</strong> {{ $locksmithProfile->contact_name }}</p>
                                    <p><strong>Business Name:</strong> {{ $locksmithProfile->business_name }}</p>
                                      <p><strong>Notification Email:</strong> {{ $locksmithProfile->notification_email }}</p>
                                    <p><strong>Address:</strong> {{ $locksmithProfile->business_address }}</p>
                                    <p><strong>Phone:</strong> {{ $locksmithProfile->business_phone }}</p>
                                    <p><strong>Years in Business:</strong> {{ $locksmithProfile->years_in_business }}</p>
                                    <p><strong>Website</strong> {{ $locksmithProfile->website_url }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Pricing Configuration -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-dollar text-primary me-2"></i>
                                        Pricing Configuration & Radius
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    @php
                                        $pricingConfig = json_decode($locksmithProfile->pricing_config, true);
                                    @endphp

                                    @if (!empty($pricingConfig))
                                        @php
                                            $orderedKeys = [
                                                // 'standard_travel_charge',
                                                // 'max_standard_distance',
                                                // 'extended_travel_charge',
                                                // 'standard_programming_charge',
                                                // 'on_board_circle_plus_programming',
                                                'additional_charges',
                                                'akl_upcharge',
                                                'default_flat_charge',
                                            ];

                                            $displayNames = [
                                                'max_standard_distance' => 'Maximum Standard Travel Radius',
                                                'programming_notes' => 'Programming Notes',
                                                'additional_charges' => 'Additional Item Programming Charge',
                                            ];

                                            $sortedPricingConfig = [];
                                            foreach ($orderedKeys as $key) {
                                                if (array_key_exists($key, $pricingConfig)) {
                                                    $sortedPricingConfig[$key] = $pricingConfig[$key];
                                                }
                                            }
                                        @endphp

                                        <div class="row g-3">
                                            @foreach ($sortedPricingConfig as $service => $price)
                                                <div class="col-12">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span class="text-dark">
                                                            {{ $displayNames[$service] ?? ucfirst(str_replace('_', ' ', $service)) }}
                                                        </span>
                                                        @if ($service === 'max_standard_distance')
                                                            <span class="fw-bold">{{ $price }}</span>
                                                        @else
                                                            <span
                                                                class="fw-bold">${{ number_format((float) $price, 2) }}</span>
                                                        @endif
                                                    </div>
                                                    <hr class="my-2">
                                                </div>

                                                {{-- Insert Maximum Extended Travel Radius --}}
                                                @if ($service === 'extended_travel_charge' && !empty($locksmithProfile->service_radius))
                                                    <div class="col-12">
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-dark">Maximum Extended Travel Radius</span>
                                                            <span
                                                                class="fw-bold">{{ $locksmithProfile->service_radius }}</span>
                                                        </div>
                                                        <hr class="my-2">
                                                    </div>
                                                @endif
                                            @endforeach

                                            {{-- Manufacturer Exceptions (Before Programming Notes) --}}
                                            @if (!empty($pricingConfig['exceptions']) && is_array($pricingConfig['exceptions']))
                                                <div class="col-12 mt-3">
                                                    <h6 style="color: rgba(255, 170, 0, 0.95);">Manufacturer Exceptions</h6>

                                                    @foreach ($pricingConfig['exceptions'] as $exception)
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <div>
                                                                <span class="text-dark">
                                                                    Make:
                                                                    {{ ucfirst(strtolower($exception['make'] ?? '')) }}
                                                                </span>
                                                                @if (!empty($exception['model']))
                                                                    <span class="text-dark ms-3">
                                                                        Model:
                                                                        {{ ucfirst(strtolower($exception['model'])) }}
                                                                    </span>
                                                                @endif
                                                                @if (!empty($exception['year']))
                                                                    <span class="text-dark ms-3">
                                                                        Year: {{ ucfirst($exception['year']) }}
                                                                    </span>
                                                                @endif
                                                            </div>
                                                            <div>
                                                                @if (!empty($exception['exclude']))
                                                                    <small class="text-danger me-2">(Excluded)</small>
                                                                @endif
                                                                <span class="fw-bold">
                                                                    ${{ number_format((float) ($exception['price'] ?? 0), 2) }}
                                                                </span>

                                                            </div>
                                                        </div>
                                                        <hr class="my-2">
                                                    @endforeach

                                                </div>
                                            @endif

                                            {{-- Programming Notes (Only show if not empty) --}}
                                            @if (!empty($pricingConfig['programming_notes']))
                                                <div class="col-12 mt-2">
                                                    <div class="d-flex justify-content-between align-items-center">
                                                        <span
                                                            class="text-dark">{{ $displayNames['programming_notes'] }}</span>
                                                        <span
                                                            class="fw-bold">{{ $pricingConfig['programming_notes'] }}</span>
                                                    </div>
                                                    <hr class="my-2">
                                                </div>
                                            @endif
                                        </div>
                                    @else
                                        <p class="text-muted mb-0">No pricing configuration specified</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Availability Schedule -->
                        <div class="col-12">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-time-five text-primary me-2"></i>
                                        Availability Schedule
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    @if ($locksmithProfile->availability_schedule)
                                        @php
                                            // Ensure availability_schedule is a string before decoding
                                            $availabilitySchedule = is_string($locksmithProfile->availability_schedule)
                                                ? json_decode($locksmithProfile->availability_schedule, true)
                                                : $locksmithProfile->availability_schedule;

                                            $groupedSchedule = [];
                                            $currentDay = '';
                                            $start = '';
                                            $end = '';

                                            // Group the start and end times by the day
                                            foreach ($availabilitySchedule as $entry) {
                                                if (isset($entry['day'])) {
                                                    // Save the previous day's data if any
        if ($currentDay && $start && $end) {
            $groupedSchedule[$currentDay][] =
                date('h:i A', strtotime($start)) .
                ' to ' .
                date('h:i A', strtotime($end));
        }
        // Set the current day
        $currentDay = ucfirst($entry['day']);
    } elseif (isset($entry['start'])) {
        $start = $entry['start'];
    } elseif (isset($entry['end'])) {
        $end = $entry['end'];
    }
}

// Add the last day entry
if ($currentDay && $start && $end) {
    $groupedSchedule[$currentDay][] =
        date('h:i A', strtotime($start)) .
        ' to ' .
        date('h:i A', strtotime($end));
                                            }
                                        @endphp

                                        <div class="table-responsive">
                                            <table class="table table">
                                                <thead class="table-secondary">
                                                    <th class="w-25 fw-semibold"> Day </th>
                                                    <th class="w-25 fw-semibold"> Time </th>
                                                </thead>
                                                <tbody>
                                                    @foreach ($groupedSchedule as $day => $timeRanges)
                                                        <tr>
                                                            <td class="w-25 fw-semibold">{{ $day }}</td>
                                                            <td>
                                                                @foreach ($timeRanges as $time)
                                                                    <span
                                                                        class="badge bg-label-primary me-2">{{ $time }}</span>
                                                                @endforeach
                                                            </td>
                                                        </tr>
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>

                                        @if (!empty($groupedSchedule))
                                            @foreach ($groupedSchedule as $day => $timeRanges)
                                                <!-- <p><strong>{{ $day }}:</strong> {{ implode(' | ', $timeRanges) }}</p> -->
                                            @endforeach
                                        @else
                                            <p>No availability schedule specified.</p>
                                        @endif
                                    @else
                                        <p>No availability schedule specified.</p>
                                    @endif

                                </div>
                            </div>
                        </div>

                        <!-- Driver's License & Retail Sales Certificate -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-id-card text-primary me-2"></i>
                                        Documents
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    @if ($locksmithProfile->owner_drivers_license)
                                        <p><strong>Driver's License:</strong></p>
                                        <img src="{{ asset('storage/' . $locksmithProfile->owner_drivers_license) }}"
                                            class="img-fluid" style="max-width: 200px;">
                                    @else
                                        <p class="text-muted">No driver's license uploaded.</p>
                                    @endif

                                    @if ($locksmithProfile->retail_sales_certificate)
                                        <p class="mt-3"><strong>Resale Sales Certificate/Business License</strong></p>
                                        <img src="{{ asset('storage/' . $locksmithProfile->retail_sales_certificate) }}"
                                            class="img-fluid" style="max-width: 200px;">
                                    @else
                                        <p class="text-muted">No retail sales certificate uploaded.</p>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="col-md-6">
                            <div class="card shadow-none border">
                                <div class="card-header bg-dark border-bottom">
                                    <h6 class="mb-0 text-muted">
                                        <i class="bx bx-star text-primary me-2"></i>
                                        Service Rating
                                    </h6>
                                </div>
                                <div class="card-body mt-3">
                                    <div class="d-flex align-items-center">
                                        <div class="display-4 fw-bold text-primary">
                                            {{ number_format($locksmithProfile->rating ?? 0.0, 1) }}
                                        </div>
                                        <div class="ms-3">
                                            @php
                                                $rating = $locksmithProfile->rating ?? 0;
                                                $fullStars = floor($rating);
                                                $decimal = $rating - $fullStars;
                                                $partialWidth = round($decimal * 100); // Convert decimal to percentage
                                            @endphp

                                            @for ($i = 1; $i <= 5; $i++)
                                                @if ($i <= $fullStars)
                                                    <i class="bx bxs-star text-warning"></i> <!-- Full Star -->
                                                @elseif($i == $fullStars + 1 && $decimal > 0)
                                                    <span class="star-wrapper">
                                                        <i class="bx bx-star"></i> <!-- Empty Star -->
                                                        <span class="star-overlay" style="--width: {{ $partialWidth }}%">
                                                            <i class="bx bxs-star"></i> <!-- Partially Filled Star -->
                                                        </span>
                                                    </span>
                                                @else
                                                    <i class="bx bx-star"></i> <!-- Empty Star -->
                                                @endif
                                            @endfor
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
