@extends('layouts.contentNavbarLayout')

@section('title', 'Change Password')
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
    <div class="col-md-6 mx-auto">
        <div class="card">
            <div class="card-header">
                <h5>Change Your Password</h5>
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

                <form action="{{ route('locksmith.update-password', auth()->id()) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="password" class="form-label">New Password</label>
                        <input type="password" class="form-control" id="password" name="password" required>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn btn-primary-edit">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection