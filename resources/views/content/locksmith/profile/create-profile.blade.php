@extends('layouts.blankLayout')

@section('title', 'Locksmith Profile')
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_PLACES_API_KEY') }}&libraries=places"></script>
@section('page-style')
    @vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
    <style>
        /* Change input border color on focus */
        input:focus,
        textarea:focus,
        select:focus,
        .form-control:focus,
        .form-select:focus,
        .input-group input:focus {
            border-color: #CD8E33 !important;
            box-shadow: 0 0 5px rgba(165, 42, 42, 0.5) !important;
            outline: none !important;
        }

        /* Ensure password field inside input-group also gets the style */
        .input-group .form-control:focus {
            border-color: #CD8E33 !important;
            box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
        }

        /* Optional: Style focus effect for checkbox */
        .form-check-input:focus {
            box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
            border-color: #CD8E33 !important;
        }

        /* Ensure the input group wrapper also gets the focus effect */
        .input-group:focus-within {
            border-color: #CD8E33 !important;
            box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
        }

        /* Apply brown border to input-group-text when the input is focused */
        .input-group:focus-within .input-group-text {
            border-color: #CD8E33 !important;
            /* Optional: slight background change */
        }

        .form-check-input:checked {
            background-color: #CD8E33 !important;
            border-color: #CD8E33 !important;
        }

        .terms-link:hover {
            color: #F5E17F;
        }

        /* Welcome Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.7);
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .welcome-modal {
            background-color: #fff;
            border-radius: 10px;
            max-width: 80%;
            width: 90%;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.5);
            position: relative;
            animation: modalFadeIn 0.3s ease-out;
        }

        .welcome-modal-header {
            background-color: #f8f9fa;
            padding: 1rem;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
            text-align: center;
            position: relative;
        }

        .welcome-modal-body {
            padding: 1.5rem;
        }

        .welcome-modal-footer {
            padding: 1rem;
            text-align: center;
            border-top: 1px solid #dee2e6;
        }

        .modal-content-box {
            background-color: rgb(255, 255, 255);
            /* Red-600 equivalent */
            color: white;
            padding: 1.5rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .close-modal {
            position: absolute;
            right: 1rem;
            top: 1rem;
            background: none;
            border: none;
            font-size: 3rem;
            cursor: pointer;
            color: #6c757d;
        }

        .close-modal:hover {
            color: #000;
        }

        .bauhaus-title {
            font-family: 'Bauhaus 93', sans-serif;
        }

        .btn-continue {
            display: inline-flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            background-color: #facc15;
            /* Yellow-400 equivalent */
            color: #000;
            font-weight: 600;
            border-radius: 0.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-continue:hover {
            background-color: #eab308;
            /* Yellow-500 equivalent */
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
@endsection

@section('content')

    @if (!$errors->any())
        <div class="modal-overlay" id="welcomeModal">
            <div class="welcome-modal">
                <div class="welcome-modal-header">
                    <!-- <header class="container mx-auto py-2 px-4 flex flex-wrap md:flex-nowrap justify-between items-center"> -->
                    <div class="max-w-xl mx-auto space-y-4 text-center">
                        <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="SpeedyAutoKeys Logo"
                            style="width: 290px; height: auto;" class="mx-auto" />
                    </div>
                    <!-- </header> -->
                    <button class="close-modal" onclick="closeModal()">&times;</button>
                </div>

                <div class="welcome-modal-body px-4 py-6">
                    <h1 class="text-center text-2xl font-bold text-yellow-400 mb-4 bauhaus-title">
                        WELCOME AUTOMOTIVE LOCKSMITHS!
                    </h1>

                    <div class="modal-content-box max-w-3xl mx-auto">
                        <div class="space-y-4 text-justify text-white leading-relaxed">
                            <p>
                                {{-- WELCOME AUTOMOTIVE LOCKSMITHS! Within weeks the <strong>Speedy Mobile Auto Keys</strong>
                                Application, a national APP, will be launching. --}}
                                WELCOME AUTOMOTIVE LOCKSMITHS to the <strong>Speedy Mobile Auto Keys</strong> Application, a
                                brand-new national APP, launched in BETA.
                            </p>

                            <p>
                                {{-- Customers needing a second set of keys will use this APP to buy the key
                                <strong>AND</strong> schedule an appointment with a local locksmith to get it cut and
                                programmed. This APP automatically determines the closest locksmith registered with the
                                APP and sends the vehicle key job order to them. --}}
                                Customers needing a second set of keys will use this APP to buy the key AND, important to
                                you, schedule an appointment with a local locksmith to get it cut and programmed. This APP
                                automatically determines the closest locksmith, registered with the APP, and sends the
                                vehicle key job order to them. That could be you with just a few simple steps.
                            </p>

                            <p>
                                As a registered locksmith, you set your own pricing and collect for the job as you normally
                                would. With Speedy, the customer purchases the key product in the APP through us. Whenever
                                possible, we use only American made ILCO Look-alikes, so you can be sure of the quality and
                                reliability.
                            </p>

                            <p>
                                The customer decides how quickly they need the job done, and with various mailing speeds,
                                can control how fast they receive it.
                            </p>

                            <p>
                                At the same time, based on availability specified in your profile, they schedule their job
                                in the APP with a 4-hour AM or 4-hour PM window. You immediately receive the work order by
                                email, and a confirmation notification by phone.
                            </p>

                            <p>
                                Finally, you call the customer to confirm and finalize the appointment.
                            </p>

                            <p>
                                This service is not meant for emergency-same-day-all-keys-lost jobs. Most of the jobs will
                                be for a second set of keys or all-keys-lost with no same or next-day service.
                            </p>

                            <p class="fw-bold text-warning">
                                Register now! Get your local area covered. Only one locksmith per zip-code so don't wait.
                            </p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif

    <div class="container-xxl">
        <div class="authentication-wrapper authentication-basic container-p-y">
            <!-- Profile Card -->
            <div class="card px-sm-6 px-0">
                <div class="card-body">
                    <!-- Logo and Website Details -->
                    <div class="text-center mb-4">
                        <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="Logo"
                            width="350" height="250" class="img-fluid" />

                        <h4 class="mb-1">Welcome to Speedy Auto Keys</h4>
                        <p class="mb-4">Your trusted partner for automotive locksmith key services. Create your profile to
                            get started.</p>
                    </div>

                    <!-- Display Validation Errors -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Display Success Message -->
                    @if (session('success'))
                        <div class="alert alert-success">
                            {!! session('success') !!}
                        </div>
                    @endif

                    <form id="locksmithProfileForm" class="mb-6" action="{{ route('locksmith.profile.store') }}"
                        method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="user_id" value="{{ $userId }}">
                        <div class="row g-3">
                            <!-- Service Area -->
                            <div class="col-md-6">
                                <label for="service_area" class="form-label">Service Area Zip Codes</label>
                                <textarea name="service_area" class="form-control" rows="3" id="service_area"
                                    placeholder="Enter one zip code per line or separated by commas">{{ old('service_area') }}</textarea>
                                <small class="text-danger">Only one locksmith per zip code allowed. Enter only the zip codes
                                    you want to cover. Recommended maximum distance from base of 30 miles.</small>
                            </div>

                            <!-- Contact Name -->
                            <div class="col-md-6">
                                <label for="contact_name" class="form-label">Contact Name</label>
                                <input type="text" name="contact_name" class="form-control"
                                    value="{{ old('contact_name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-6">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email"
                                        value="{{ $email }}" disabled required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-6">
                                    <label for="email" class="form-label">Notification Email</label>
                                    <input type="email" class="form-control" id="notification_email"
                                        name="notification_email" value="{{ $email }}" required>
                                </div>
                            </div>

                            <div class="mb-6">
                                <label for="website" class="form-label">Website Link</label>
                                <input type="url" class="form-control" id="website" name="website_url"
                                    value="{{ old('website_url', $website_url ?? '') }}"
                                    placeholder="https://yourwebsite.com">
                                <small id="website-status-msg" class="text-muted"></small>
                            </div>

                            <!-- Business Name -->
                            <div class="col-md-6">
                                <label for="business_name" class="form-label">Business Name</label>
                                <input type="text" name="business_name" class="form-control"
                                    value="{{ old('business_name') }}" required>
                            </div>

                            <!-- Business Address -->
                            <div class="col-md-6">
                                <label for="business_address" class="form-label">Business Address</label>
                                <input type="text" id="business_address" name="business_address" class="form-control"
                                    value="{{ old('business_address') }}" required>
                                <small class="text-muted">Start typing and select an address from the dropdown.</small>
                                <small class="text-muted">Physical location, not mailing address</small>
                            </div>

                            <!-- Business Phone -->
                            <div class="col-md-6">
                                <label for="business_phone" class="form-label">Business Phone</label>
                                <input type="text" name="business_phone" class="form-control"
                                    value="{{ old('business_phone') }}" required>
                            </div>

                            <!-- Number of Years in Business -->
                            <div class="col-md-6">
                                <label for="years_in_business" class="form-label">Number of Years in Business</label>
                                <input type="number" name="years_in_business" class="form-control"
                                    value="{{ old('years_in_business') }}" min="0" required>
                            </div>

                            <!-- Upload Driver's License -->
                            <div class="col-md-6">
                                <label for="drivers_license" class="form-label">Upload Business Owners Drivers
                                    License</label>
                                <input type="file" name="drivers_license" class="form-control"
                                    accept="image/*,application/pdf" required>
                            </div>

                            <!-- Upload Retail Sales Certificate -->
                            <div class="col-md-6">
                                <label for="retail_sales_certificate" class="form-label">Upload Retail Sales Certificate
                                    OR Business License</label>
                                <input type="file" name="retail_sales_certificate" class="form-control"
                                    accept="image/*,application/pdf" required>
                            </div>

                            <!-- Pricing Configuration Explanation -->
                            <div class="col-md-12">
                                <h5 class="text-dark">Price Configuration – What you need to know.</h5>
                                <p class="text-dark">
                                    Speedy Mobile Auto Keys goes to the customers' location for no charge, advertised as
                                    <strong>FREE MOBILE SERVICE</strong>. For those locksmiths with a shop, the quoted job
                                    cost is the same. So, it's important to price smart. As you normally do, price out your
                                    service based on the competition, paying closest attention to your local dealer prices,
                                    which usually gives you plenty of room to compete. With Speedy, you have the valuable
                                    option to price out your service per manufacturer, giving you the opportunity to charge
                                    based on their various dealer price ranges.
                                </p>
                                <p class="text-dark">
                                    On-board programmable key products are priced the same. After viewing the programming
                                    procedure, the customer is given the choice to program themselves or hire a locksmith
                                    for the service charges listed below.
                                </p>
                                <p class="text-dark">
                                    The cost of this service is just <strong>$19 per job</strong>, subtracted from the
                                    stated Flat Service Charge below, and collected upfront from the customer as a
                                    non-refundable earnest deposit on the job. You simply collect the balance from the
                                    customer upon completion of the job. For example, if your Service Charge is $169 below,
                                    the job order will show a balance of $150, since we have already collected $19.
                                </p>
                                {{-- <p class="text-muted">
                                    Please note below the only required Manufacturer Service Charge is the first line,
                                    <strong>ALL (default)</strong>. Use added manufacturer lines as exceptions to the
                                    default Service Charge. <strong>DO NOT</strong> list all manufacturers, only the
                                    exceptions. Also, if you do not program certain manufacturers' keys in the drop-down
                                    menu below, add the manufacturer's line, enter $0, and check the 'exclude' box next to
                                    it.
                                </p> --}}
                                <p class="text-dark">
                                    Enter your standard Service Charge in the default 'Service Charge' field below. This is
                                    your usual mobile Service Fee for cutting and programming a key product, excluding
                                    product and cost to originate a key when no key is available to copy - AKL. You may edit
                                    the Service Charge for individual manufacturers if you want. If you do not program
                                    certain manufactures products, place a checkmark in the provided "exclude" box. Next
                                    enter the AKL; the additional labor you charge to originate a key when all keys are
                                    lost. It is important to keep this charge separate, since it won't always apply.
                                    Finally, provide us your availability. The customer will choose a 4 hour window.
                                    Recommended hours are 8AM to 4PM. If you do, two windows will be offered, 8 - 12PM and
                                    12PM to 4PM. Then, when talking to customer, a more precise time window can be
                                    discussed.
                                </p>
                            </div>

                            <!-- Flat Service Charge Section -->
                            <div class="col-md-12">
                                <h6 class="text-dark">Flat Service Charge (Per Manufacturer)</h6>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Default Flat Service Charge (ALL)</label>
                                <input type="number" name="pricing_config[default_flat_charge]" class="form-control"
                                    value="{{ old('pricing_config.default_flat_charge', 169) }}" step="0.01" required>
                                <small class="text-muted d-block mt-2">
                                   This is the amount you typically charge for the majority of the vehicles to program the key product. Add any exceptions below.
                                </small>
                            </div>

                               <div class="mb-3">
                                <label class="form-label">Additional Item Programming Charge: </label>
                                <input type="number" name="pricing_config[additional_charges]" class="form-control"
                                    value="{{ old('pricing_config.additional_charges', 0) }}" step="0.01" >
                                <small class="text-muted d-block mt-2">
                                  This is the amount to charge to program additional keys/FOBS/Remotes in the same appointment. In other-words, the Default Service Charge applies to the first item, with each additional key/FOBS/Remotes adding this charge to the total for the same vehicle.
                                </small>
                            </div>

                            <!-- Manufacturer Exceptions -->
                            {{-- <div id="manufacturer_exceptions_wrapper">
                                @php
                                    $allMakes = collect($makes)
                                        ->map(function ($make) {
                                            return strtoupper($make);
                                        })
                                        ->sort()
                                        ->values()
                                        ->all();

                                    $defaultCharge = old('pricing_config.default_flat_charge', 169);
                                @endphp

                                @foreach ($allMakes as $index => $make)
                                    <div
                                        class="row manufacturer-exception mb-2 {{ $index >= 5 ? 'manufacturer-hidden d-none' : '' }}">
                                        <div class="col-md-4">
                                            <label class="form-label">Manufacturer</label>
                                            <select name="pricing_config[exceptions][{{ $index }}][make]"
                                                class="form-control" {{ $index < 5 ? 'required' : '' }}>
                                                <option value="{{ $make }}" selected>
                                                    {{ ucfirst(strtolower($make)) }}</option>
                                            </select>
                                        </div>
                                        <div class="col-md-3">
                                            <label class="form-label">Flat Service Charge</label>
                                            <input type="number"
                                                name="pricing_config[exceptions][{{ $index }}][price]"
                                                class="form-control"
                                                value="{{ old('pricing_config.exceptions.' . $index . '.price', $defaultCharge) }}"
                                                step="0.01">
                                        </div>
                                        <div class="col-md-3 d-flex align-items-end">
                                            <div class="form-check">
                                                <input class="form-check-input" type="checkbox"
                                                    name="pricing_config[exceptions][{{ $index }}][exclude]"
                                                    value="1"
                                                    {{ old('pricing_config.exceptions.' . $index . '.exclude', false) ? 'checked' : '' }}>
                                                <label class="form-check-label">Exclude</label>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- Show More/Less Button -->
                            @if (count($allMakes) > 5)
                                <div class="text-center mt-3 mb-3">
                                    <button type="button" class="btn btn-secondary" id="toggleManufacturers">
                                        Show More Manufacturers
                                    </button>
                                </div>
                            @endif --}}

                            <!-- Default Charges -->


                            @php
                              $defaultCharge = old('pricing_config.default_flat_charge', 169);
                              @endphp
<!-- Exceptions -->
<h5>Exceptions and Exclusions</h5>
<div id="exceptions_wrapper">
    @foreach(old('pricing_config.exceptions', []) as $index => $exception)
        <div class="row exception-entry mb-2">
            <!-- Make -->
            <div class="col-md-3">
                <label>Make</label>
                <select class="form-control make-select"
                        name="pricing_config[exceptions][{{ $index }}][make]">
                    <option value="">-- Select Make --</option>
                    @foreach($products->pluck('vehicle_make')->unique() as $make)
                        <option value="{{ $make }}" {{ ($exception['make'] ?? '') == $make ? 'selected' : '' }}>
                            {{ $make }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- Model -->
            <div class="col-md-3">
                <label>Model</label>
                <select class="form-control model-select"
                        name="pricing_config[exceptions][{{ $index }}][model]">
                    <option value="all">-- All Model --</option>
                    @if(!empty($exception['make']))
                        @foreach($products->where('vehicle_make', $exception['make'])->pluck('vehicle_model')->unique() as $model)
                            <option value="{{ $model }}" {{ ($exception['model'] ?? '') == $model ? 'selected' : '' }}>
                                {{ $model }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Year -->
            <div class="col-md-2">
                <label>Year</label>
                <select class="form-control year-select"
                        name="pricing_config[exceptions][{{ $index }}][year]">
                    <option value="all">-- All Year --</option>
                    @if(!empty($exception['model']))
                        @php
                            $years = collect(
                                $products->where('vehicle_make', $exception['make'])
                                         ->where('vehicle_model', $exception['model'])
                                         ->pluck('vehicle_year')
                            )
                            ->flatMap(fn($y) => explode(',', $y))
                            ->map(fn($y) => trim($y))
                            ->unique()
                            ->sort();
                        @endphp
                        @foreach($years as $year)
                            <option value="{{ $year }}" {{ ($exception['year'] ?? '') == $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    @endif
                </select>
            </div>

            <!-- Charge -->
            <div class="col-md-2">
                <label>Charge</label>
                <input type="number" class="form-control"
                       name="pricing_config[exceptions][{{ $index }}][price]"
                       value="{{ $exception['price'] ?? '' }}" step="0.01">
            </div>

            <!-- Exclude -->
            <div class="col-md-2 d-flex align-items-end">
                <div class="form-check">
                    <input type="checkbox" class="form-check-input"
                           name="pricing_config[exceptions][{{ $index }}][exclude]"
                           value="1" {{ !empty($exception['exclude']) ? 'checked' : '' }}>
                    <label class="form-check-label">Exclude</label>
                </div>
            </div>
        </div>
    @endforeach
</div>

<button type="button" class="btn btn-primary" id="addException">Add Exception</button>




                            <!-- All-Keys-Lost (AKL) Up-Charge -->
                            <div class="col-md-6 mt-4">
                                <label class="form-label">All-Keys-Lost (AKL) Up-Charge</label>
                                <input type="number" name="pricing_config[akl_upcharge]" class="form-control"
                                    value="{{ old('pricing_config.akl_upcharge', 50) }}" step="0.01">
                                <small class="text-muted">Automatically added into the job if the customer states he has no
                                    existing key.</small>
                            </div>

                            {{-- <!-- Add NOTES Field for Programming Charges -->
                        <div class="col-md-12">
                            <label for="programming_notes" class="form-label">Programming Notes</label>
                            <textarea id="programming_notes" name="pricing_config[programming_notes]" class="form-control auto-grow"
                                rows="20" style="min-height: calc(1.5em * 20);" oninput="autoGrow(this)">{{ old('pricing_config.programming_notes') }}</textarea>
                            <small>Specify any additional programming charges for specific makes/models here.</small>
                        </div> --}}

                            <!-- Availability Schedule -->
                            <div class="col-md-12">
                                <label class="form-label">Availability Schedule</label>
                                <div id="availability-container">
                                   
                                </div>
                                <button type="button" class="btn btn-secondary mt-2" id="add-day">
                                    <i class="bx bx-plus"></i> Add Day
                                </button>
                            </div>

                            <!-- Rating -->
                            {{-- <div class="col-md-6">
                                <label for="rating" class="form-label">Rating</label>
                                <input type="number" name="rating" class="form-control"
                                    value="{{ old('rating', 0.0) }}" step="0.1" min="0" max="5">
                            </div> --}}
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary-edit d-grid w-100">Create Profile</button>
                            <!-- <a href="{{ route('locksmith.dashboard') }}" class="btn btn-outline-secondary d-grid w-100 mt-2">Cancel</a> -->
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.js"></script>

   <script>
        let products = @json($products);
        let service_charge = {{ $defaultCharge }};
        // helpers
        function unique(arr) {
            return [...new Set(arr)];
        }

        function splitYears(str) {
            return String(str || '')
                .split(',')
                .map(s => s.trim())
                .filter(Boolean);
        }

        function getYears(make, model) {
            const years = new Set();
            products.forEach(p => {
                if (make && p.vehicle_make !== make) return;
                if (model && model !== 'all' && p.vehicle_model !== model) return;
                splitYears(p.vehicle_year).forEach(y => years.add(y));
            });
            return Array.from(years).sort((a, b) => Number(a) - Number(b));
        }

        // Add Exception (unchanged except default year options use "all")
        document.getElementById('addException').addEventListener('click', function() {
            const wrapper = document.getElementById('exceptions_wrapper');
            const index = wrapper.querySelectorAll('.exception-entry').length;

            const allMakes = unique(products.map(p => p.vehicle_make));
            let makeOptions = '<option value="">-- Select Make --</option>';
            allMakes.forEach(m => {
                makeOptions += `<option value="${m}">${m}</option>`;
            });

            const html = `
    <div class="row exception-entry mb-2 align-items-end">
        <div class="col-md-3">
            <label>Make</label>
            <select class="form-control make-select" name="pricing_config[exceptions][${index}][make]">
                ${makeOptions}
            </select>
        </div>
        <div class="col-md-3">
            <label>Model</label>
            <select class="form-control model-select" name="pricing_config[exceptions][${index}][model]">
                <option value="all">-- All Model --</option>
            </select>
        </div>
        <div class="col-md-2">
            <label>Year</label>
            <select class="form-control year-select" name="pricing_config[exceptions][${index}][year]">
                <option value="all">-- All Year --</option>
            </select>
        </div>
        <div class="col-md-2">
            <label>Charge</label>
            <input type="number" class="form-control" name="pricing_config[exceptions][${index}][price]" value='${service_charge}' step="0.01">
        </div>
        <div class="col-md-1">
            <div class="form-check me-2">
                <input type="checkbox" class="form-check-input" name="pricing_config[exceptions][${index}][exclude]" value="1">
                <label class="form-check-label">Exclude</label>
            </div>
        </div>
        <div class="col-md-1 text-end">
            <button type="button" class="btn btn-danger btn-sm remove-exception">×</button>
        </div>
    </div>`;
            wrapper.insertAdjacentHTML('beforeend', html);
        });

        // Remove
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-exception')) {
                e.target.closest('.exception-entry').remove();
            }
        });

        // Make → populate models + years (years across all models for that make)
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('make-select')) return;

            const make = e.target.value;
            const row = e.target.closest('.exception-entry');
            const modelSelect = row.querySelector('.model-select');
            const yearSelect = row.querySelector('.year-select');

            modelSelect.innerHTML = '<option value="all">-- All Model --</option>';
            yearSelect.innerHTML = '<option value="all">-- All Year --</option>';

            if (make) {
                const models = unique(products.filter(p => p.vehicle_make === make).map(p => p.vehicle_model));
                models.forEach(m => {
                    modelSelect.innerHTML += `<option value="${m}">${m}</option>`;
                });

                const years = getYears(make, 'all');
                years.forEach(y => {
                    yearSelect.innerHTML += `<option value="${y}">${y}</option>`;
                });
            }
        });

        // Model → populate years (respect make + model)
        document.addEventListener('change', function(e) {
            if (!e.target.classList.contains('model-select')) return;

            const row = e.target.closest('.exception-entry');
            const make = row.querySelector('.make-select').value;
            const model = e.target.value;
            const yearSelect = row.querySelector('.year-select');

            yearSelect.innerHTML = '<option value="all">-- All Year --</option>';

            if (make) {
                const years = getYears(make, model);
                years.forEach(y => {
                    yearSelect.innerHTML += `<option value="${y}">${y}</option>`;
                });
            }
        });
    </script>


    <script>

        document.addEventListener('DOMContentLoaded', function() {

            function openModal() {
                document.getElementById('welcomeModal').style.display = 'flex';
                document.body.style.overflow = 'hidden'; // Prevent scrolling behind modal
            }

            window.closeModal = function() {
                document.getElementById('welcomeModal').style.display = 'none';
                document.body.style.overflow = 'auto'; // Restore scrolling
            }

            // Open modal when page loads
            openModal();

            // Initialize Google Places Autocomplete for business address
            const businessAddressInput = document.getElementById('business_address');

            if (businessAddressInput) {
                const autocomplete = new google.maps.places.Autocomplete(businessAddressInput, {
                    types: ['address']
                });

                // When place is selected, fill in the address field with formatted address
                autocomplete.addListener('place_changed', function() {
                    const place = autocomplete.getPlace();

                    if (!place.geometry) {
                        // User entered the name of a place that was not suggested
                        alert(
                            "No address details available for this input. Please select an address from the dropdown."
                        );
                        return;
                    }

                    // Fill the address field with the formatted address
                    businessAddressInput.value = place.formatted_address;

                    // Optional: You can extract additional address components if needed
                    // For example: postal code, city, state, etc.
                    // These could be stored in hidden fields if you need them separately
                });

                // Prevent form submission when Enter is pressed in the address field
                // (to allow selecting from the dropdown instead)
                businessAddressInput.addEventListener('keydown', function(e) {
                    if (e.key === 'Enter' && e.target === businessAddressInput) {
                        e.preventDefault();
                    }
                });
            }

            // Your existing availability schedule code
            const container = document.getElementById('availability-container');
            const addButton = document.getElementById('add-day');
            // Rest of your existing code...
        });

        document.addEventListener('DOMContentLoaded', function() {
    const container = document.getElementById('availability-container');
    const addButton = document.getElementById('add-day');
    const daysOfWeek = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'];

    function updateRemoveButtons() {
        const removeButtons = container.getElementsByClassName('remove-entry');
        Array.from(removeButtons).forEach((btn) => {
            btn.disabled = removeButtons.length === 1;
        });
    }

    function createEntry(day = '', start = '08:00', end = '16:00') {
        const newEntry = document.createElement('div');
        newEntry.className = 'availability-entry mb-3';
        newEntry.innerHTML = `
            <div class="row g-3 align-items-center">
              <div class="col-md-3">
                <select name="availability_schedule[][day]" class="form-select day-select">
                  <option value="">Select Day</option>
                  ${daysOfWeek.map(d => `
                    <option value="${d}" ${d === day ? 'selected' : ''}>
                      ${d.charAt(0).toUpperCase() + d.slice(1)}
                    </option>
                  `).join('')}
                </select>
              </div>
              <div class="col-md-4">
                <div class="d-flex align-items-center">
                  <input type="time" name="availability_schedule[][start]" class="form-control" value="${start}">
                  <span class="mx-2">to</span>
                  <input type="time" name="availability_schedule[][end]" class="form-control" value="${end}">
                </div>
              </div>
              <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-entry">
                  <i class="bx bx-trash"></i>
                </button>
              </div>
            </div>
        `;

        // Prevent duplicate days
        newEntry.querySelector('.day-select').addEventListener('change', function() {
            const selectedDay = this.value;
            const existingDays = Array.from(container.querySelectorAll('.day-select'))
                .map(select => select.value)
                .filter(value => value !== '');

            if (existingDays.filter(d => d === selectedDay).length > 1) {
                alert('This day has already been added!');
                this.value = '';
            }
        });

        // Remove row
        newEntry.querySelector('.remove-entry').addEventListener('click', function() {
            newEntry.remove();
            updateRemoveButtons();
        });

        return newEntry;
    }

    // Auto-generate all 7 days with 8AM–4PM
    daysOfWeek.forEach(day => {
        container.appendChild(createEntry(day, '08:00', '16:00'));
    });

    // Add custom new entry when user clicks "Add Day"
    addButton.addEventListener('click', function() {
        container.appendChild(createEntry());
        updateRemoveButtons();
    });

    updateRemoveButtons();
});

        document.addEventListener('DOMContentLoaded', function() {
            const serviceAreaInput = document.getElementById('service_area');

            const validationMsg = document.createElement('small');
            validationMsg.className = 'text-danger d-block mt-1';
            serviceAreaInput.parentNode.appendChild(validationMsg);

            if (serviceAreaInput) {
                // Real-time regex validation
                serviceAreaInput.addEventListener('input', function() {
                    const zips = this.value.split(/[\s,]+/).map(zip => zip.trim());
                    const invalidZips = zips.filter(zip => zip && !/^\d{5}$/.test(zip));

                    if (invalidZips.length > 0) {
                        validationMsg.textContent = `Invalid ZIP code(s): ${invalidZips.join(', ')}`;
                    } else {
                        validationMsg.textContent = '';
                    }
                });

                // Google API ZIP validation on blur
                serviceAreaInput.addEventListener('blur', async function() {
                    let zips = this.value.split(/[\s,]+/).map(zip => zip.trim());
                    const validZips = [];
                    const invalidZips = [];

                    for (const zip of zips) {
                        if (!/^\d{5}$/.test(zip)) continue;

                        const isValid = await validateZipWithGoogle(zip);
                        if (isValid) validZips.push(zip);
                        else invalidZips.push(zip);
                    }

                    // Remove duplicates & format
                    // const uniqueZips = [...new Set(validZips)];
                    // this.value = uniqueZips.join(', ');

                    if (invalidZips.length > 0) {
                        validationMsg.textContent =
                            `Invalid or non-existent ZIP(s): ${invalidZips.join(', ')}`;
                    } else {
                        validationMsg.textContent = '';
                    }
                });
            }

            // Call Google Geocoding API to validate a ZIP code
            async function validateZipWithGoogle(zip) {
                try {
                    const apiKey = "{{ env('GOOGLE_PLACES_API_KEY') }}"; // Or inject via meta tag or JS
                    const response = await fetch(
                        `https://maps.googleapis.com/maps/api/geocode/json?address=${zip}&key=${apiKey}`);
                    const data = await response.json();

                    if (data.status === "OK") {
                        // Optional: verify that the result is a ZIP code in the US
                        const hasPostalCode = data.results.some(result =>
                            result.address_components.some(component =>
                                component.types.includes('postal_code')
                            )
                        );
                        return hasPostalCode;
                    }
                } catch (error) {
                    console.error('ZIP validation error:', error);
                }
                return false;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const websiteInput = document.getElementById('website');
            const statusMsg = document.getElementById('website-status-msg');

            websiteInput.addEventListener('blur', function() {
                const value = this.value.trim();
                const pattern =
                    /^(https?:\/\/)?([\w\-]+\.)+[a-zA-Z]{2,63}(\/[\w\-._~:/?#[\]@!$&'()*+,;=]*)?$/;

                if (!pattern.test(value)) {
                    this.setCustomValidity('Please enter a valid website URL.');
                    statusMsg.textContent = '';
                    return;
                } else {
                    this.setCustomValidity('');
                }

                statusMsg.textContent = '⏳ Checking website...';
                statusMsg.classList.remove('text-danger', 'text-success');
                statusMsg.classList.add('text-muted');

                fetch('/check-website-url', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                .getAttribute('content'),
                        },
                        body: JSON.stringify({
                            url: value
                        }),
                    })
                    .then(res => res.json())
                    .then(data => {
                        if (data.valid) {
                            statusMsg.textContent = '✅ Website is reachable.';
                            statusMsg.classList.remove('text-danger');
                            statusMsg.classList.add('text-success');
                        } else {
                            statusMsg.textContent = '❌ Could not check website';
                            statusMsg.classList.remove('text-success');
                            statusMsg.classList.add('text-danger');
                        }
                    })
                    .catch(() => {
                        statusMsg.textContent = '❌ Could not check website.';
                        statusMsg.classList.remove('text-success');
                        statusMsg.classList.add('text-danger');
                    });
            });
        });


        const phoneInput = document.querySelector('input[name="business_phone"]');
        phoneInput.addEventListener('input', function(e) {
            let cleaned = this.value.replace(/\D/g, '').slice(0, 10);
            let formatted = '';

            if (cleaned.length > 6) {
                formatted = `(${cleaned.slice(0, 3)}) ${cleaned.slice(3, 6)}-${cleaned.slice(6)}`;
            } else if (cleaned.length > 3) {
                formatted = `(${cleaned.slice(0, 3)}) ${cleaned.slice(3)}`;
            } else if (cleaned.length > 0) {
                formatted = `(${cleaned}`;
            }

            this.value = formatted;
        });

        const makes = Object.values(@json($makes ?? [])).sort((a, b) => a.localeCompare(b));
        console.log(makes);

        document.addEventListener('DOMContentLoaded', function() {
            // Toggle Manufacturers visibility
            const toggleButton = document.getElementById('toggleManufacturers');
            const hiddenManufacturers = document.querySelectorAll('.manufacturer-hidden');
            let isExpanded = false;

            if (toggleButton) {
                toggleButton.addEventListener('click', function() {
                    isExpanded = !isExpanded;
                    hiddenManufacturers.forEach(elem => {
                        elem.classList.toggle('d-none');
                    });
                    toggleButton.textContent = isExpanded ? 'Show Less Manufacturers' :
                        'Show More Manufacturers';
                });
            }

            // Set default service charge when the default charge changes
            const defaultChargeInput = document.querySelector('input[name="pricing_config[default_flat_charge]"]');
            const serviceChargeInputs = document.querySelectorAll(
                'input[name^="pricing_config[exceptions]["][name$="[price]"]');

            if (defaultChargeInput) {
                defaultChargeInput.addEventListener('change', function() {
                    const defaultValue = this.value;
                    serviceChargeInputs.forEach(input => {
                        if (!input.value || input.value == '{{ $defaultCharge }}') {
                            input.value = defaultValue;
                        }
                    });
                });
            }
        });
    </script>
@endsection
