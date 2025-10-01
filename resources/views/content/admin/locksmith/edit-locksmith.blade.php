@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Locksmith')


@section('page-style')
@vite([
'resources/assets/vendor/scss/pages/page-auth.scss'
])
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
</style>
@endsection


@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-6">
            <div class="card-header">
                <h5 class="mb-0">Edit Locksmith</h5>
            </div>
            <div class="card-body">
                @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                @endif

                <form action="{{ route('admin.locksmith.update', $locksmith->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <!-- <div class="col-md-6">
                            <label for="name" class="form-label">Full Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $locksmith->name) }}" required>
                        </div> -->
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $locksmith->email) }}" required>
                        </div>
                        <!-- Service Area (Locksmith Profile) -->
                        <div class="col-md-6">
                            <label for="service_area" class="form-label">Service Area</label>
                            <input type="text" class="form-control" id="service_area" name="service_area" value="{{ old('service_area', trim($locksmith->locksmithProfile->service_area ?? '', '"')) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Account Status</label>
                            <select id="status" class="form-select" name="status">
                                <option value="pending" {{ old('status', $locksmith->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                                <option value="approved" {{ old('status', $locksmith->status) == 'approved' ? 'selected' : '' }}>Approved</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary-edit me-3">Update Locksmith</button>
                        <a href="{{ route('admin.locksmith.view') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Include intl-tel-input CSS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">

<!-- Include intl-tel-input JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/intlTelInput.min.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {
        var input = document.querySelector("#phone_number");
        var iti = window.intlTelInput(input, {
            utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
            separateDialCode: true, // Shows country code separately
            preferredCountries: ['us', 'gb', 'in'], // Preferred countries
            initialCountry: "auto",
            geoIpLookup: function(callback) {
                fetch('https://ipapi.co/json/')
                    .then(function(res) {
                        return res.json();
                    })
                    .then(function(data) {
                        callback(data.country_code);
                    })
                    .catch(function() {
                        callback('us'); // Default to US if lookup fails
                    });
            }
        });

        // Extract country code and local number from the stored phone number
        var savedPhoneNumber = "{{ old('phone_number', $locksmith->phone_number) }}"; // Get value from database
        if (savedPhoneNumber) {
            iti.setNumber(savedPhoneNumber); // Set the full number in the input
        }

        // Restrict input to numeric values only
        input.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, ''); // Remove non-numeric characters
        });

        input.addEventListener('input', function() {
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10); // Truncate to 10 digits
            }
        });
        // Ensure we save the full phone number (with country code) on form submission
        document.querySelector("form").addEventListener("submit", function() {
            input.value = iti.getNumber(); // Convert input to international format before submission
        });
    });
</script>

@endsection