@extends('layouts/contentNavbarLayout')

@section('title', 'Add Product')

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
                    <h5 class="mb-0">Add New Product</h5>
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
                    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Name</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    value="{{ old('name') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vehicle_make" class="form-label">Vehicle Make</label>
                                <input type="text" class="form-control" id="vehicle_make" name="vehicle_make"
                                    value="{{ old('vehicle_make') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vehicle_model" class="form-label">Vehicle Model</label>
                                <input type="text" class="form-control" id="vehicle_model" name="vehicle_model"
                                    value="{{ old('vehicle_model') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label for="vehicle_year" class="form-label">Vehicle Year</label>
                                <input type="text" class="form-control" id="vehicle_year" name="vehicle_year"
                                    value="{{ old('vehicle_year') }}" placeholder="e.g. 2002, 2003, 2004" required>
                            </div>
                            <div class="col-md-6">
                                <label for="programming_type" class="form-label">Programming Type</label>
                                <select id="programming_type" class="form-select" name="programming_type" required>
                                    <option value="" disabled {{ old('programming_type') ? '' : 'selected' }}>
                                        Select Programming Type
                                    </option>
                                    @foreach (\App\Models\ProgrammingType::all() as $type)
                                        <option value="{{ $type->id }}"
                                            {{ old('programming_type') == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="price" class="form-label">Price</label>
                                <input type="number" class="form-control" id="price" name="price"
                                    value="{{ old('price') }}" step="0.01" required>
                            </div>
                            <div class="col-md-6">
                                <label for="title" class="form-label">Title</label>
                                <input type="text" class="form-control" id="title" name="title"
                                    value="{{ old('title') }}" required>
                            </div>
                              <div class="col-md-6">
                                <label for="title" class="form-label">Supplier</label>
                                <select name="supplier_id" id="supplier_id" class="form-control">
                                    <option value="">Select Supplier</option>
                                    @forEach($suppliers as $supplier)

                                    <option value="{{$supplier->id}}">{{$supplier->name}}</option>

                                    @endforeach
                                </select>
                               
                            </div>
                            <div class="col-md-12">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
                            </div>
                            <div class="col-md-12">
                                <label for="programming_notes" class="form-label">Programming Notes</label>
                                <textarea class="form-control" id="programming_notes" name="programming_notes" rows="5"
                                    style="resize: vertical; max-height: 625px;">{{ old('programming_notes') }}</textarea>
                            </div>
                            <div class="col-md-6">
                                <label for="image" class="form-label">Product Image</label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                            </div>
                        </div>
                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary-edit me-3">Add Product</button>
                            <a href="{{ route('admin.products.view') }}" class="btn btn-outline-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
