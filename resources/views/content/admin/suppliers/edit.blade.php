@extends('layouts/contentNavbarLayout')

@section('title', 'Edit Supplier')

@section('page-style')
@vite(['resources/assets/vendor/scss/pages/page-auth.scss'])
<style>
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
    .input-group .form-control:focus {
        border-color: #CD8E33 !important;
        box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
    }
    .form-check-input:focus {
        box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
        border-color: #CD8E33 !important;
    }
    .input-group:focus-within {
        border-color: #CD8E33 !important;
        box-shadow: 0 0 5px rgba(165, 42, 42, 0.2) !important;
    }
    .input-group:focus-within .input-group-text {
        border-color: #CD8E33 !important;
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
                <h5 class="mb-0">Edit Supplier</h5>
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

                <form action="{{ route('supplier.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label">Supplier Name</label>
                            <input type="text" class="form-control" id="name" name="name"
                                   value="{{ old('name', $supplier->name) }}" required>
                        </div>

                        <div class="col-md-6">
                            <label for="phone_number" class="form-label">Phone Number</label>
                            <input type="tel" class="form-control phone_number" name="phone"
                                   value="{{ old('phone', $supplier->phone) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="extension" class="form-label">Extension</label>
                            <input type="text" class="form-control" id="extension" name="extension"
                                   value="{{ old('extension', $supplier->extension) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="contact_name" class="form-label">Contact Name</label>
                            <input type="text" class="form-control" id="contact_name" name="contact_name"
                                   value="{{ old('contact_name', $supplier->contact_name) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Email Address</label>
                            <input type="email" class="form-control" id="email" name="email"
                                   value="{{ old('email', $supplier->email) }}" required>
                        </div>

                        <div class="col-md-12">
                            <label for="mailing_address" class="form-label">Mailing Address</label>
                            <input type="text" class="form-control" id="mailing_address" name="mailing_address"
                                   value="{{ old('mailing_address', $supplier->mailing_address) }}">
                        </div>

                        <div class="col-md-12">
                            <label for="notes" class="form-label">Notes</label>
                            <input type="text" class="form-control" id="notes" name="notes"
                                   value="{{ old('notes', $supplier->notes) }}">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary-edit me-3">Update</button>
                        <a href="{{ route('supplier.index') }}" class="btn btn-outline-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- intl-tel-input CSS/JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/17.0.8/css/intlTelInput.css">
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

            input.form.addEventListener("submit", function () {
                input.value = iti.getNumber();
            });
        });
    });
</script>
@endsection
