@extends('layouts/contentNavbarLayout')

@section('title', 'Create Supplier')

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
    .iti{
        width: 100%;
    }
</style>
@endsection

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-6">
            <div class="card-header">
                <h5 class="mb-0">Create Supplier</h5>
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
                <form action="{{ route('supplier.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Supplier Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                        </div>
                         <div class="col-md-6">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <br />
                            <input type="tel" class="form-control phone_number" id="" name="phone" value="{{ old('phone') }}" >
                        </div>
                         <div class="col-md-6">
                            <label for="name" class="form-label">Extension</label>
                            <input type="text" class="form-control" id="extension" name="extension" value="{{ old('extension') }}" >
                        </div>
                         <div class="col-md-6">
                            <label for="name" class="form-label">Contact Name</label>
                            <input type="text" class="form-control" id="contact_name" name="contact_name" value="{{ old('contact_name') }}" >
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required>
                        </div>
                       
                       
                        <div class="col-md-12">
                            <label for="address" class="form-label">Mailing Address</label>
                            <input type="text" class="form-control" id="mailing_address" name="mailing_address" value="{{ old('mailing_address') }}">
                        </div>
                        <div class="col-md-12">
                            <label for="address" class="form-label">Notes</label>
                            <input type="text" class="form-control" id="notes" name="notes" value="{{ old('notes') }}">
                        </div>
                       
                       
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary-edit me-3">Create</button>
                        <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
    document.addEventListener("DOMContentLoaded", function () {
        const phoneInputs = document.querySelectorAll(".phone_number");

        phoneInputs.forEach(function (input) {
            const iti = window.intlTelInput(input, {
                utilsScript: "https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/js/utils.js",
                separateDialCode: true,
                preferredCountries: ['us', 'gb', 'in'],
                initialCountry: "auto",
                geoIpLookup: function (callback) {
                    fetch('https://ipapi.co/json/')
                        .then(res => res.json())
                        .then(data => callback(data.country_code))
                        .catch(() => callback('us'));
                }
            });

            // Restrict input to numeric only
            input.addEventListener('input', function () {
                this.value = this.value.replace(/[^0-9]/g, '').slice(0, 10);
            });

             input.addEventListener('input', function() {
            if (this.value.length > 10) {
                this.value = this.value.slice(0, 10); // Truncate to 10 digits
            }
        });

            // Convert to international format on form submit
            input.form.addEventListener("submit", function () {
                input.value = iti.getNumber();
            });
        });
    });
</script>


@endsection