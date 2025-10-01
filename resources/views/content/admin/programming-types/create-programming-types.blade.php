@extends('layouts.contentNavbarLayout')

@section('title', 'Add Programming Type')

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
                    <h5 class="mb-0">Add New Programming Type</h5>
                </div>
                <div class="card-body">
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
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Programming Type Form -->
                    <form id="programmingTypeForm" action="{{ route('admin.programming-types.store') }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Programming Type Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Enter programming type (e.g., OBDII, OBP1)" value="{{ old('name') }}"
                                    required>
                                <small class="text-muted">This will be displayed in the product creation form.</small>
                            </div>
                            <div class="col-md-12">
                                <label for="procedure" class="form-label">Programming Procedure</label>
                                <textarea class="form-control" id="procedure" name="procedure" rows="4"
                                    style="resize: vertical; max-height: 625px;" required>{{ old('procedure') }}</textarea>
                                <small class="text-muted">Describe the step-by-step programming instructions shown in the
                                    app.</small>
                            </div>
                            <div class="col-md-12">
                                <label for="image" class="form-label">Upload Image</label>
                                <input class="form-control" type="file" id="image" name="image" accept="image/*">
                                <small class="text-muted">Optional image to show with this programming type.</small>
                            </div>
                            <div class="col-md-12">
                                <label for="message_if_locksmith" class="form-label">Message (If Locksmith
                                    Available)</label>
                                <textarea class="form-control" id="message_if_locksmith" name="message_if_locksmith"
                                    rows="3" style="resize: vertical; max-height: 625px;"
                                    required>{{ old('message_if_locksmith') }}</textarea>
                                <small class="text-muted">This message is shown if a locksmith is available for this
                                    programming type.</small>
                            </div>
                            <div class="col-md-12">
                                <label for="message_if_no_locksmith" class="form-label">Message (If No Locksmith
                                    Available)</label>
                                <textarea class="form-control" id="message_if_no_locksmith" name="message_if_no_locksmith"
                                    rows="3" style="resize: vertical; max-height: 625px;"
                                    required>{{ old('message_if_no_locksmith') }}</textarea>
                                <small class="text-muted">This message is shown if no locksmith is available.</small>
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary-edit me-3">Add Programming Type</button>
                            <a href="{{ route('admin.programming-types.view') }}"
                                class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection