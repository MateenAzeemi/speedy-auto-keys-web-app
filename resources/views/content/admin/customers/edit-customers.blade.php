@extends('layouts/contentNavbarLayout')

@section('title', 'Edit User')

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
                <h5 class="mb-0">Edit User</h5>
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

                <form action="{{ route('admin.customers.update', $customer->id) }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $customer->name) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $customer->email) }}" required>
                        </div>
                        <div class="col-md-6">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Leave blank to keep current password">
                        </div>
                        <div class="col-md-6">
                            <label for="role" class="form-label">Role</label>
                            <select id="role" class="form-select" name="role">
                                <option value="user" {{ old('role', $customer->role) == 'user' ? 'selected' : '' }}>User</option>
                                <option value="locksmith" {{ old('role', $customer->role) == 'locksmith' ? 'selected' : '' }}>Locksmith</option>
                                <option value="admin" {{ old('role', $customer->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $customer->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Primary Phone Number</label>
                            <br />
                            <input type="tel" class="form-control phone_number" id="" name="phone_number" value="{{ old('phone_number', $customer->phone_number) }}" required>
                        </div>
                         <div class="col-md-6">
                            <label for="phone_number" class="form-label">Secondary Phone Number</label>
                            <br />
                            <input type="tel" class="form-control phone_number" id="" name="secondary_phone_number" value="{{ old('secondary_phone_number', $customer->secondary_phone_number) }}" >
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary-edit me-3">Update</button>
                        <a href="{{ route('admin.customers.view') }}" class="btn btn-outline-secondary">Cancel</a>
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