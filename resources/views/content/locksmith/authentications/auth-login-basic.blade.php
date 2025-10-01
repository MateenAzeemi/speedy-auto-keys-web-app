@extends('layouts/blankLayout')

@section('title', 'Locksmith Login - Speedy Auto Keys')

@section('page-style')
@vite([
'resources/assets/vendor/scss/pages/page-auth.scss',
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

  .form-check-input:checked {
    background-color: #CD8E33 !important;
    border-color: #CD8E33 !important;
  }
</style>
@endsection

@section('content')
<div class="container-xxl">
  <div class="authentication-wrapper authentication-basic container-p-y">
    <div class="authentication-inner">
      <!-- Login -->
      <div class="card px-sm-6 px-0">
        <div class="card-body">
          @if(session('success'))
          <div class="alert alert-success alert-dismissible" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
          @endif
          <!-- Logo -->
          <div class="app-brand justify-content-center">
            <a href="{{ url('/') }}" class="app-brand-link gap-2">
              <img src="{{ asset('assets/images/PNG Logo Files/Transparent Logo.png') }}" alt="Logo" width="350" , height="250" class="img-fluid" />
            </a>
          </div>
          <!-- /Logo -->
          <h4 class="mb-1">Welcome Locksmith! 🔑</h4>
          <p class="mb-6">Sign in to access your dashboard</p>

          @if(session('error'))
          <div class="alert alert-danger alert-dismissible" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
            </button>
          </div>
          @endif

          <form id="formAuthentication" class="mb-6" action="{{ route('locksmith.login') }}" method="POST">
            @csrf
            <div class="mb-6">
              <label for="email" class="form-label">Email</label>
              <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required autofocus>
            </div>
            <div class="mb-6 form-password-toggle">
              <label class="form-label" for="password">Password</label>
              <div class="input-group input-group-merge">
                <input type="password" id="password" class="form-control" name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" required>
                <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
              </div>
            </div>
            <div class="mb-8">
              <div class="d-flex justify-content-between mt-8">
                <div class="form-check mb-0 ms-2">
                  <input class="form-check-input" type="checkbox" id="remember-me">
                  <label class="form-check-label" for="remember-me">
                    Remember Me
                  </label>
                </div>
              </div>
            </div>
            <div class="mb-6">
              <button class="btn btn-primary-edit d-grid w-100" type="submit">
                Sign In
              </button>
            </div>
          </form>

          <p class="text-center">
            <span>New Locksmith?</span>
            <a href="{{ url('/locksmith/register') }}">
              <span class="text-color-400">Register as a Locksmith</span>
            </a>
          </p>
        </div>
      </div>
    </div>
    <!-- /Login -->
  </div>
</div>
@endsection