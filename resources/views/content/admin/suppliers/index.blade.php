@extends('layouts/contentNavbarLayout')

@section('title', 'Suppliers')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Suppliers List</h5>
                     <a href="{{ route('supplier.create') }}" class="btn btn-primary-edit">Add Supplier</a>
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
                                    <th>Supplier Name</th>
                                    <th>Phone Number </th>
                                    <th>Extension</th>
                                    <th>Contact Name</th>
                                    <th>Email Address</th>
                                     <th>Mailing Address</th>
                                    <th>Notes</th>
                                  
                                  
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($suppliers as $supplier)
                                    <tr>
                                  
                                       
                                        <td>{{ $supplier->name ?? 'N/A' }}</td>
                                         <td>{{ $supplier->phone ?? 'N/A' }}</td>
                                          <td>{{ $supplier->extension ?? 'N/A' }}</td>
                                           <td>{{ $supplier->contact_name ?? 'N/A' }}</td>
                                            <td>{{ $supplier->email ?? 'N/A' }}</td>
                                             <td>{{ $supplier->mailing_address ?? 'N/A' }}</td>
                                              <td>{{ $supplier->notes ?? 'N/A' }}</td>
                                         
                                       


                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('supplier.edit', $supplier->id) }}"><i
                                                            class="bx bx-edit-alt me-2"></i> Edit</a>
                                                    <form action="{{ route('supplier.destroy', $supplier->id) }}"
                                                        method="POST" class="d-inline"
                                                        onsubmit="return confirm('Are you sure?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="dropdown-item "><i
                                                                class="bx bx-trash"></i> Delete</button>
                                                    </form>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                                @if ($suppliers->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No suppliers found.</td>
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
