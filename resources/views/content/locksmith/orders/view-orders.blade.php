@extends('layouts/contentNavbarLayout')

@section('title', 'Orders Management')

@section('content')
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Orders List</h5>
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
                                    <th>Customer</th>
                                    <th>Email</th>
                                    <th>Vehicle Make</th>
                                    <th>Vehicle Model</th>
                                    <th>Vehicle Year</th>
                                    <th>Status</th>
                                    <th>Assigned Locksmith</th>
                                    <th>Assigned Locksmith Name</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{ $order->id }}</td>
                                        <td>{{ optional($order->user)->name ?? 'N/A' }}</td>
                                        <td>{{ optional($order->user)->email ?? 'N/A' }}</td>
                                        <td>{{ $order->product->vehicle_make }}</td>
                                        <td>{{ $order->product->vehicle_model }}</td>
                                        <td>{{ $order->product->vehicle_year }}</td>
                                        <td>
                                            @if ($order->status === 'completed')
                                                <span class="badge bg-success">Completed</span>
                                            @elseif($order->status === 'confirmed')
                                                <span class="badge bg-warning">Confirmed</span>
                                            @else
                                                <span class="badge bg-secondary">Pending</span>
                                            @endif
                                        </td>
                                        <td>{{ $order->locksmith ? $order->locksmith->id : 'Only Porduct' }}</td>
                                        <td>{{ $order->locksmith ? $order->locksmith->business_name : 'Only Product' }}</td>


                                        <td class="text-center">
                                            <div class="dropdown">
                                                <button type="button" class="btn p-0 dropdown-toggle hide-arrow"
                                                    data-bs-toggle="dropdown"><i
                                                        class="bx bx-dots-vertical-rounded"></i></button>
                                                <div class="dropdown-menu">
                                                    <a class="dropdown-item"
                                                        href="{{ route('locksmith.orders.detail', $order->id) }}"><i
                                                            class="bx bx-edit-alt me-2"></i> Edit</a>
                                                    <form action="{{ route('locksmith.orders.delete', $order->id) }}"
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
                                @if ($orders->isEmpty())
                                    <tr>
                                        <td colspan="6" class="text-center text-muted">No orders found.</td>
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
