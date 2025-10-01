@extends('layouts/contentNavbarLayout')

@section('title', 'Edit User')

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

                <form action="{{ route('customers.update', $customer->id) }}" method="POST">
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
                        <div class="col-md-6">
                            <label for="address" class="form-label">Address</label>
                            <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $customer->address) }}">
                        </div>
                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <br />
                            <input type="tel" class="form-control" id="phone_number" name="phone_number" value="{{ old('phone_number', $customer->phone_number) }}" required>
                        </div>
                    </div>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary me-3">Update</button>
                        <a href="{{ route('customers.view') }}" class="btn btn-outline-secondary">Cancel</a>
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
        var savedPhoneNumber = "{{ old('phone_number', $customer->phone_number) }}"; // Get value from database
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