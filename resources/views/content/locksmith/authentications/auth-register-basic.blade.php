@extends('layouts.blankLayout')

@section('title', 'Locksmith Register')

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
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <!-- Register Card -->
      <div class="card px-sm-6 px-0">
        <div class="card-body">
          <!-- Logo -->
          <a href="{{ url('/') }}" class="app-brand-link gap-2">
            <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="Logo" width="350" , height="250" class="img-fluid" />
          </a>
          <!-- /Logo -->
          <h4 class="mb-1">Register as Locksmith 🛠️</h4>
          <p class="mb-6">Your account will be reviewed by an admin before activation.</p>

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
          @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
          @endif

          <form id="locksmithRegistrationForm" class="mb-6" action="{{ route('locksmith.register') }}" method="POST">
            @csrf
            <!-- <div class="mb-6">
              <label for="name" class="form-label">Full Name</label>
              <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Enter your full name" required autofocus>
              @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> -->

            <div class="mb-6">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" placeholder="Enter your email" required>
              @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <!-- <div class="mb-6">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="text" class="form-control @error('phone_number') is-invalid @enderror" id="phone" name="phone_number" value="{{ old('phone_number') }}" placeholder="Enter your phone number" required>
              @error('phone_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> -->

            <!-- <div class="mb-6">
              <label for="company_name" class="form-label">Company Name</label>
              <input type="text" class="form-control @error('company_name') is-invalid @enderror" id="company_name" name="company_name" value="{{ old('company_name') }}" placeholder="Enter your company name" required>
              @error('company_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> -->

            <!-- <div class="mb-6">
              <label for="address" class="form-label">Address</label>
              <input type="text" class="form-control @error('address') is-invalid @enderror" id="address" name="address" value="{{ old('address') }}" placeholder="Enter your address" required>
              @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div> -->

            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="password">Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control @error('password') is-invalid @enderror" name="password" placeholder="********" required />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
              @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="password_confirmation">Confirm Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password_confirmation" class="form-control" name="password_confirmation" placeholder="********" required />
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
            </div>

            <div class="my-8">
              <div class="form-check mb-0 ms-2">
                <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox" id="terms-conditions" name="terms" required>
                <label class="form-check-label" for="terms-conditions">
                  I agree to <a href="javascript:void(0);" class="text-color-400 terms-link">privacy policy & terms</a>
                </label>
              </div>
              @error('terms') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>

            <button class="btn btn-primary-edit d-grid w-100">
              Register
            </button>
          </form>

          <p class="text-center">
            <span>Already have an account?</span>
            <a href="{{ route('locksmith.login') }}">
              <span class="text-color-400">Sign in instead</span>
            </a>
          </p>
        </div>
      </div>
      <!-- Register Card -->
    </div>
  </div>
</div>
@endsection