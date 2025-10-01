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

  .text-danger {
    font-size: 0.875rem;
  }
</style>
@endsection
@section('content')
<div class="row">
  <div class="col-md-6 mx-auto">
    <div class="card">
      <div class="card-header">
        <h5>Deactivate Account</h5>
      </div>
      <div class="card-body">
        <div class="alert alert-danger">
          <strong>Warning:</strong> Deactivating your account will remove your services from our system.
        </div>

        <form action="{{ route('locksmith.deactivate' )}}" method="POST">
          @csrf
          <div class="mb-4">
            <p>Are you sure you want to deactivate your account? This action cannot be undone.</p>
          </div>
          <div class="mb-3">
            <label for="password" class="form-label">Enter Password</label>
            <input
              type="password"
              class="form-control @error('password') is-invalid @enderror"
              id="password"
              name="password"
              required>
            @error('password')
            <small class="text-danger">{{ $message }}</small>
            @enderror

          </div>
          <div class="d-flex justify-content-between mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">
              Cancel
            </a>
            <button type="submit" class="btn btn-danger">
              Deactivate Account
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection