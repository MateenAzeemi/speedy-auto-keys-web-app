@extends('layouts/contentNavbarLayout')

@section('title', 'Locksmith Management')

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
    </style>
@endsection

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header  justify-content-between ">
                    <h5 class="mb-0">Locksmith List</h5>
                  
                    <!-- <form method="GET" action="{{ route('admin.locksmith.view') }}" class="d-flex">
                        <input type="text" name="search" class="form-control me-2 custom-input" placeholder="Search Service Area by Zip Code" value="{{ request('search') }}">
                        <button type="submit" class="btn btn-primary-edit">Search</button>
                    </form> -->
                       <div class="card mb-4 mt-5">
                        <div class="card-body">
                            <h5 class="card-title">Appointment Deposit</h5>
                            <form action="{{ route('admin.locksmith.deposit') }}" method="POST" class="row g-3 mb-4">
                                @csrf

                                <div class="col-md-4">
                                    <label class="form-label">Value</label>
                                    <div class="input-group">
                                        <input type="number" class="form-control" name="deposit" step="0.01" min="0" value="{{ $deposit }}" required>
                                        <span class="input-group-text" id="valueSymbol">$</span>
                                    </div>
                                </div>

                                <div class="col-md-4 d-flex align-items-end">
                                    <button type="submit" class="btn btn-warning" >
                                        Update Deposit
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                            </button>
                        </div>
                    @endif
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>ID</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($locksmiths as $locksmith)
                                    <tr>
                                        <td>{{ $locksmith->id }}</td>
                                        <td>{{ $locksmith->email }}</td>

                                        <td>
                                            @if ($locksmith->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @else
                                                <span class="badge bg-warning">Pending</span>
                                            @endif
                                        </td>
                                        <td>{{ $locksmith->created_at->format('d M Y') }}</td>
                                        <td class="text-center">

                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.locksmith.show', $locksmith->id) }}">
                                                        <i class="bx bx-user"></i> View Profile
                                                    </a>
                                                    <a class="dropdown-item"
                                                        href="{{ route('admin.locksmith.edit', $locksmith->id) }}"><i
                                                            class="bx bx-edit-alt"></i> Edit</a>
                                                    <form action="{{ route('admin.locksmith.delete', $locksmith->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item "><i
                                                                class="bx bx-trash"></i> Delete</button>
                                                    </form>
                                                </div>
                                                @if ($locksmith->status !== 'approved')
                                                    <br />
                                                    <form action="{{ route('admin.locksmith.approve', $locksmith->id) }}"
                                                        method="POST" class="d-inline">
                                                        @csrf
                                                        <br />
                                                        <button type="submit" class="btn btn-sm btn-success">
                                                            <i class="bx bx-check-circle"></i> Approve
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($locksmiths->isEmpty())
                                    <tr>
                                        <td colspan="8" class="text-center text-muted">No locksmiths found.</td>
                                    </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
