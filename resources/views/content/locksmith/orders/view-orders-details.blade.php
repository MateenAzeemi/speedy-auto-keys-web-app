@extends('layouts/contentNavbarLayout')

@section('title', 'Order Details')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-6">
                <div class="card-header">
                    <h5 class="mb-0">Order Details</h5>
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

                    <div class="row g-3">
                        <!-- Non-editable Fields -->
                        <div class="col-md-6">
                            <label for="customer_name" class="form-label">Customer</label>
                            <input type="text" class="form-control" id="customer_name" name="customer_name"
                                value="{{ $order->user->name }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="customer_phone" class="form-label">Email</label>
                            <input type="text" class="form-control" id="customer_phone" name="customer_phone"
                                value="{{ $order->user->email }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="vehicle_info" class="form-label">Vehicle</label>
                            <input type="text" class="form-control" id="vehicle_info" name="vehicle_info"
                                value="{{ $order->product->vehicle_make }} {{ $order->product->vehicle_model }} ({{ $order->product->vehicle_year }})"
                                disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="key_type" class="form-label">Programming Type</label>
                            <input type="text" class="form-control" id="key_type" name="key_type"
                                value="{{ $order->product->programming_type }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="total_price" class="form-label">Total Price</label>
                            <input type="text" class="form-control" id="total_price" name="total_price"
                                value="${{ $order->total_price }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="status" class="form-label">Order Status</label>
                            <input type="text" class="form-control" id="status" name="status"
                                value="{{ ucfirst($order->status) }}" disabled>
                        </div>
                        <div class="col-md-6">
                            <label for="locksmith" class="form-label">Locksmith</label>
                            <input type="text" class="form-control" id="locksmith" name="locksmith"
                                value="{{ $order->locksmith ? $order->locksmith->business_name : 'Not Assigned' }}"
                                disabled>
                        </div>

                        <!-- Editable Fields -->
                        <div class="col-md-6">
                            <label for="locksmith_id" class="form-label">Assign Locksmith</label>
                            <form action="{{ route('locksmith.orders.assign', $order->id) }}" method="POST">
                                @csrf
                                <select name="locksmith_id" class="form-select" disabled>
                                    <option value="">Select Locksmith</option>
                                    @foreach ($locksmiths as $locksmith)
                                        <option value="{{ $locksmith->id }}"
                                            {{ $order->locksmith_id == $locksmith->id ? 'selected' : '' }} disabled>
                                            {{ $locksmith->id }}</option>
                                    @endforeach
                                </select>
                                {{-- <button type="submit" class="btn btn-primary-edit mt-2">Assign Locksmith</button> --}}
                            </form>
                        </div>

                        <div class="col-md-6">
                            <label for="status" class="form-label">Update Status</label>
                            <form action="{{ route('locksmith.orders.update', $order->id) }}" method="POST">
                                @csrf
                                <select name="status" class="form-select" required>
                                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pending
                                    </option>
                                    <option value="confirmed" {{ $order->status == 'confirmed' ? 'selected' : '' }}>
                                        Confirmed
                                    </option>
                                    <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>
                                        Completed</option>
                                </select>
                                <button type="submit" class="btn btn-primary-edit mt-2">Update Status</button>
                            </form>
                        </div>
                    </div>
                    <div class="mt-4">
                        <a href="{{ route('locksmith.orders.view') }}" class="btn btn-outline-secondary">Back to Orders</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
