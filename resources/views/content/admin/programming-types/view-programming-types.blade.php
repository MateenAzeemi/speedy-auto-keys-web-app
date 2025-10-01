@extends('layouts.contentNavbarLayout')

@section('title', 'Programming Types List')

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

        /* Ensure input group wrapper also gets the focus effect */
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

        .table-responsive {
            margin-top: 20px;
        }

        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .btn-edit {
            background-color: #CD8E33;
            color: white;
        }

        .btn-edit:hover {
            background-color: #B67D2A;
            color: white;
        }
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="mb-0">Programming Types List</h5>
                    <div class="d-flex gap-2 flex-wrap">
                        <a href="{{ route('admin.programming-types.create') }}" class="btn btn-primary-edit btn-sm">
                            <i class="bx bx-plus"></i> Add New Type
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <!-- Display Success Message -->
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
                        <form action="{{ route('admin.programming-types.view') }}" method="GET" class="row g-2">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control custom-input"
                                        placeholder="Search programming types..." value="{{ request('search') }}">
                                    <button class="btn" type="submit" style="background-color: #CD8E33; color: white;">
                                        <i class="bx bx-search"></i> Search
                                    </button>
                                    @if (request('search'))
                                        <a href="{{ route('admin.programming-types.view') }}" class="btn btn-outline-secondary">
                                            <i class="bx bx-x"></i> Clear
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </form>
                    </div>

                    <!-- Programming Types Table -->
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'id', 'direction' => request('sort') == 'id' && request('direction') == 'desc' ? 'asc' : 'desc', 'search' => request('search')]) }}"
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
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'name', 'direction' => request('sort') == 'name' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Name
                                            @if (request('sort') == 'name')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'procedure', 'direction' => request('sort') == 'procedure' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Procedure
                                            @if (request('sort') == 'procedure')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'message_if_locksmith', 'direction' => request('sort') == 'message_if_locksmith' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Message (Locksmith Available)
                                            @if (request('sort') == 'message_if_locksmith')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'message_if_no_locksmith', 'direction' => request('sort') == 'message_if_no_locksmith' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Message (No Locksmith)
                                            @if (request('sort') == 'message_if_no_locksmith')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'image', 'direction' => request('sort') == 'image' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Image
                                            @if (request('sort') == 'image')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th>
                                        <a href="{{ route('admin.programming-types.view', ['sort' => 'created_at', 'direction' => request('sort') == 'created_at' && request('direction') == 'asc' ? 'desc' : 'asc', 'search' => request('search')]) }}"
                                            class="text-white d-flex align-items-center">
                                            Created At
                                            @if (request('sort') == 'created_at')
                                                <i
                                                    class="bx bx-{{ request('direction') == 'asc' ? 'up' : 'down' }}-arrow-alt ms-1"></i>
                                            @endif
                                        </a>
                                    </th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($programmingTypes as $type)
                                    <tr>
                                        <td>{{ $type->id }}</td>
                                        <td>{{ $type->name }}</td>
                                        <td>{{ Str::limit($type->procedure, 50) }}</td>
                                        <td>{{ Str::limit($type->message_if_locksmith, 50) }}</td>
                                        <td>{{ Str::limit($type->message_if_no_locksmith, 50) }}</td>
                                        <td>
                                            @if ($type->image)
                                                <img src="{{ asset('storage/' . $type->image) }}" alt="Programming Type Image"
                                                    class="img-fluid" style="max-width: 100px; max-height: 100px;">
                                            @else
                                                <span class="text-muted">No image</span>
                                            @endif
                                        </td>
                                        <td>{{ $type->created_at->format('Y-m-d H:i:s') }}</td>
                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.programming-types.edit', $type->id) }}">
                                                        <i class="bx bx-edit-alt me-2"></i> Edit
                                                    </a>
                                                    <form action="{{ route('admin.programming-types.delete', $type->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure you want to delete this type?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item">
                                                            <i class="bx bx-trash me-2"></i> Delete
                                                        </button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center">No programming types found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <!-- Pagination Links -->
                        @if ($programmingTypes->hasPages())
                            <div class="d-flex justify-content-between align-items-center mt-3">
                                <div class="text-muted">
                                    Showing {{ $programmingTypes->firstItem() }} to {{ $programmingTypes->lastItem() }} of
                                    {{ $programmingTypes->total() }} entries
                                </div>
                                <nav aria-label="Page navigation">
                                    <ul class="pagination mb-0">
                                        @if ($programmingTypes->onFirstPage())
                                            <li class="page-item disabled">
                                                <span class="page-link">Previous</span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $programmingTypes->previousPageUrl() }}"
                                                    rel="prev">Previous</a>
                                            </li>
                                        @endif

                                        @foreach ($programmingTypes->getUrlRange(1, $programmingTypes->lastPage()) as $page => $url)
                                            @if ($page == $programmingTypes->currentPage())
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

                                        @if ($programmingTypes->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $programmingTypes->nextPageUrl() }}"
                                                    rel="next">Next</a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <span class="page-link">Next</span>
                                            </li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection