@extends('layouts/contentNavbarLayout')

@section('title', 'Product Management')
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
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Product List</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <!-- Import CSV Form -->
                        <form action="{{ route('admin.products.import') }}" method="POST" enctype="multipart/form-data"
                            class="d-flex align-items-center">
                            @csrf
                            <input type="file" class="form-control form-control-sm me-2 flex-wrap" id="csv_file"
                                name="csv_file" required>
                            <button type="submit" class="btn btn-success btn-sm" id="import-btn">
                                <i class="bx bx-upload mr-2 mb-1"></i> Import CSV
                            </button>
                        </form>

                        <!-- Export CSV Button -->
                        <form action="{{ route('admin.products.export') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="btn btn-info btn-sm" onclick="downloadCSV()">
                                <i class="bx bx-download mr-2 mb-1"></i> Export CSV
                            </button>
                        </form>

                        <!-- Add Product Button -->
                        <a href="{{ route('admin.products.create') }}" class="btn btn-primary-edit btn-sm">
                            <i class="bx bx-plus" style="color: red"></i> Add New Product
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="alert alert-danger alert-dismissible" role="alert">
                            {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    <!-- Search Form -->
                    <div class="mb-3">
                        <form action="{{ route('admin.products.view') }}" method="GET" class="row g-2">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <!-- <input type="text" class="form-control" placeholder="Search products..." name="search" value="{{ request('search') }}"> -->
                                    <input type="text" name="search" class="form-control custom-input"
                                        placeholder="Search products..." value="{{ request('search') }}">
                                    <button class="btn" type="submit" style="background-color: #CD8E33; color: white;">
                                        <i class="bx bx-search"></i> Search
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('admin.products.view') }}" class="btn btn-outline-secondary">
                                            <i class="bx bx-x"></i> Clear
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Add this after the search form and before the table -->
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Sales Tax</h5>
                            <form action="{{ route('admin.products.sales_tax') }}" method="POST" class="row g-3 mb-4">
                                @csrf

                                <div class="col-md-4">
                                    <label class="form-label">Value</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="sales_tax" min="0" value="{{ $sales_tax }}" required>
                                        <span class="input-group-text" id="">%</span>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-warning" >
                                        Update Tax
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                        
                    <div class="card mb-4">
                        <div class="card-body">
                            <h5 class="card-title">Bulk Price Update</h5>
                            <form action="{{ route('admin.products.bulk-update-prices') }}" method="POST" class="row g-3"
                                id="bulkPriceUpdateForm">
                                @csrf
                                <!-- Pass current search query if exists -->
                                @if(request()->has('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif

                                <div class="col-md-4">
                                    <label class="form-label">Update Type</label>
                                    <select class="form-select" name="update_type" required>
                                        <option value="percentage">Percentage Increase</option>
                                        <option value="fixed">Fixed Amount Increase</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Value</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="value" step="0.01" min="0" required>
                                        <span class="input-group-text" id="valueSymbol">%</span>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-warning" onclick="return confirmBulkUpdate()">
                                        Update Prices
                                    </button>
                                </div>
                            </form>

                               <form action="{{ route('admin.products.bulk-update-prices2') }}" method="POST" class="row g-3 mt-4"
                                id="bulkPriceUpdateForm2">
                                @csrf
                                <!-- Pass current search query if exists -->
                                @if(request()->has('search'))
                                    <input type="hidden" name="search" value="{{ request('search') }}">
                                @endif

                                <div class="col-md-4">
                                    <label class="form-label">Update Type</label>
                                    <select class="form-select" name="update_type" required>
                                        <option value="percentage">Percentage Decrease</option>
                                        <option value="fixed">Fixed Amount Descrease</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label">Value</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="value" step="0.01" min="0" required>
                                        <span class="input-group-text" id="valueSymbol">%</span>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-warning" onclick="return confirmBulkUpdate2()">
                                        Update Prices
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'id', 'direction' => request('sort') == 'id' && request('direction') == 'desc' ? 'asc' : 'desc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            ID
                                            @if (request('sort') == 'id')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'desc' ? 'down' : 'up' }}-arrow-alt ms-1"></i>
                                            @elseif(!request('sort'))
                                                <i class="bx bx-down-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'name', 'direction' => request('sort') == 'name' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Name
                                            @if (request('sort') == 'name')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'title', 'direction' => request('sort') == 'title' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Title
                                            @if (request('sort') == 'title')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'vehicle_make', 'direction' => request('sort') == 'vehicle_make' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Vehicle Make
                                            @if (request('sort') == 'vehicle_make')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'vehicle_model', 'direction' => request('sort') == 'vehicle_model' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Vehicle Model
                                            @if (request('sort') == 'vehicle_model')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'vehicle_year', 'direction' => request('sort') == 'vehicle_year' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Vehicle Year
                                            @if (request('sort') == 'vehicle_year')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'programming_type', 'direction' => request('sort') == 'programming_type' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Programming Type
                                            @if (request('sort') == 'programming_type')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.products.view', ['sort' => 'price', 'direction' => request('sortszy') == 'price' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Price
                                            @if (request('sort') == 'price')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>Image</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($products as $product)
                                    <tr>
                                        <td>{{ $product->id }}</td>
                                        <td>{{ $product->name }}</td>
                                        <td>{{ $product->title }}</td>
                                        <td>{{ $product->vehicle_make }}</td>
                                        <td>{{ $product->vehicle_model }}</td>
                                        <td>({{ $product->vehicle_year }})</td>
                                        <td>{{ $product->programmingType ? ucfirst($product->programmingType->name) : 'N/A' }}
                                        </td>
                                        <td>{{ ucfirst($product->price) }}</td>
                                        <td>
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="Product Image" width="50">
                                            @else
                                                No Image
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.products.edit', $product->id) }}"><i
                                                            class="bx bx-edit-alt me-2"></i> Edit</a>
                                                    <!-- <button type="button" class="dropdown-item copy-btn" data-id="{{ $product->id }}"
                                                                                                                data-name="{{ $product->name }}" data-vehicle-make="{{ $product->vehicle_make }}"
                                                                                                                data-vehicle-model="{{ $product->vehicle_model }}" data-vehicle-year="{{ $product->vehicle_year }}"
                                                                                                                data-programming-type="{{ $product->programming_type }}" data-price="{{ $product->price }}">
                                                                                                                <i class="bx bx-copy me-2"></i> Copy
                                                                                                            </button> -->
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.products.duplicate', $product->id) }}"
                                                        onclick="return confirm('Are you sure you want to duplicate this product?');">
                                                        <i class="bx bx-copy me-2"></i> Copy
                                                    </a>
                                                    <form action="{{ route('admin.products.delete', $product->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item "><i class="bx bx-trash"></i>
                                                            Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="9" class="text-center">No products found</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                        <!-- Pagination Links -->
                        <div class="d-flex justify-content-between align-items-center mt-3">
                            <div class="text-muted">
                                Showing {{ $products->firstItem() }} to {{ $products->lastItem() }} of
                                {{ $products->total() }} entries
                            </div>
                            <nav aria-label="Page navigation">
                                <ul class="pagination mb-0">
                                    {{-- Previous Page Link --}}
                                    @if ($products->onFirstPage())
                                        <li class="page-item disabled">
                                            <span class="page-link">Previous</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->previousPageUrl() }}"
                                                rel="prev">Previous</a>
                                        </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @foreach ($products->getUrlRange(1, $products->lastPage()) as $page => $url)
                                        @if ($page == $products->currentPage())
                                            <li class="page-item active">
                                                <span class="page-link"
                                                    style="background-color: rgb(205,142,51); border-color: rgb(205,142,51); color: #fff;">
                                                    {{ $page }}
                                                </span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                            </li>
                                        @endif
                                    @endforeach


                                    {{-- Next Page Link --}}
                                    @if ($products->hasMorePages())
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $products->nextPageUrl() }}" rel="next">Next</a>
                                        </li>
                                    @else
                                        <li class="page-item disabled">
                                            <span class="page-link">Next</span>
                                        </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('csv_file').addEventListener('change', function () {
            validateCSV();
        });

        document.querySelector('form').addEventListener('submit', function (event) {
            if (!validateCSV()) {
                event.preventDefault();
            }
        });

        function validateCSV() {
            const fileInput = document.getElementById('csv_file');
            const filePath = fileInput.value;
            const allowedExtensions = /(\.csv)$/i;

            if (!allowedExtensions.exec(filePath)) {
                alert('Invalid file format! Please upload a CSV file.');
                fileInput.value = ''; // Clear the file input
                return false;
            }
            return true;
        }
        // document.addEventListener('DOMContentLoaded', function() {
        //     document.querySelectorAll('.copy-btn').forEach(button => {
        //         button.addEventListener('click', function() {
        //             const productDetails = `ID: ${this.dataset.id}\nName: ${this.dataset.name}\nVehicle Make: ${this.dataset.vehicleMake}\nVehicle Model: ${this.dataset.vehicleModel}\nVehicle Year: ${this.dataset.vehicleYear}\nProgramming Type: ${this.dataset.programmingType}\nPrice: ${this.dataset.price}`;

        //             navigator.clipboard.writeText(productDetails).then(() => {
        //                 alert('Product details copied to clipboard!');
        //             }).catch(err => {
        //                 console.error('Error copying text: ', err);
        //             });
        //         });
        //     });
        // });

        function downloadCSV() {
            window.location.href = "{{ route('admin.products.export') }}?search={{ request('search') }}";
        }

        // Update the value symbol based on selected update type
        document.querySelector('select[name="update_type"]').addEventListener('change', function () {
            const symbol = this.value === 'percentage' ? '%' : '$';
            document.getElementById('valueSymbol').textContent = symbol;
        });

        // Confirmation dialog for bulk update
        function confirmBulkUpdate() {
            const form = document.getElementById('bulkPriceUpdateForm');
            const updateType = form.querySelector('select[name="update_type"]').value;
            const value = form.querySelector('input[name="value"]').value;
            const symbol = updateType === 'percentage' ? '%' : '$';

            const searchQuery = form.querySelector('input[name="search"]')?.value;
            let message = `Are you sure you want to increase all product prices by ${value}${symbol}?`;

            if (searchQuery) {
                message = `Are you sure you want to increase prices of filtered products by ${value}${symbol}?`;
            }

            return confirm(message);
        }


         function confirmBulkUpdate2() {
            const form = document.getElementById('bulkPriceUpdateForm2');
            const updateType = form.querySelector('select[name="update_type"]').value;
            const value = form.querySelector('input[name="value"]').value;
            const symbol = updateType === 'percentage' ? '%' : '$';

            const searchQuery = form.querySelector('input[name="search"]')?.value;
            let message = `Are you sure you want to decrease all product prices by ${value}${symbol}?`;

            if (searchQuery) {
                message = `Are you sure you want to decrease prices of filtered products by ${value}${symbol}?`;
            }

            return confirm(message);
        }
    </script>
@endsection