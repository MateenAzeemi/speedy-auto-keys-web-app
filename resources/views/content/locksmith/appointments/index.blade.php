@extends('layouts.contentNavbarLayout')
@section('title', 'My Appointments')
@section('content')
    <div class="row">
        <div class="col-md-12">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">My Appointments</h5>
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

                    @if ($appointments->isEmpty())
                        <p>No appointments yet.</p>
                    @else
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Id</th>
                                        <th>Customer</th>
                                        <th>Phone</th>
                                        <th>Appointment</th>
                                        <th>Time</th>
                                        <th>Location</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($appointments as $appointment)
                                        <tr>
                                            <td>{{ $appointment->id }}</td>
                                            <td>{{ $appointment->customer ? $appointment->customer->name : 'Unknown' }}</td>
                                            <td>{{ $appointment->customer ? $appointment->customer->phone_number : 'N/A' }}
                                            </td>
                                            <td>{{ $appointment->appointment_date }}</td>
                                            <td>{{ $appointment->appointment_time }}</td>
                                            <td>{{ $appointment->location }}</td>
                                            <td>
                                                @if ($appointment->status == 'confirmed')
                                                    <div class="badge badge-success">Confirmed</div>
                                                @else
                                                    <div class="badge badge-primary">Need Confirmation</div>
                                                @endif
                                            </td>
                                            <td>
                                                <button class="btn btn-sm btn-outline-warning" type="button"
                                                    data-bs-toggle="collapse"
                                                    data-bs-target="#details-{{ $appointment->id }}">
                                                    View More
                                                </button>
                                            </td>
                                        </tr>

                                        {{-- Expandable Row --}}
                                        <tr class="collapse" id="details-{{ $appointment->id }}">
                                            <td colspan="8">
                                                <div class="p-3 border rounded bg-light">
                                                    <div class="row mb-3">
                                                        <div class="col-md-6">
                                                            <strong>Alternative Phone:</strong>
                                                            {{ $appointment->customer->secondary_phone_number ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-6">
                                                            <strong>Email Address:</strong>
                                                            {{ $appointment->customer->email ?? 'N/A' }}
                                                        </div>
                                                    </div>

                                                    <div class="border p-2 mb-3">
                                                        <div class="row">
                                                            <div class="col-md-3"><strong>Make:</strong>
                                                                {{ $appointment->order->product->vehicle_make ?? 'N/A' }}
                                                            </div>
                                                            <div class="col-md-3"><strong>Model:</strong>
                                                                {{ $appointment->order->product->vehicle_model ?? 'N/A' }}
                                                            </div>
                                                            <div class="col-md-2"><strong>Year:</strong>
                                                                {{ $appointment->order->product->vehicle_year ?? 'N/A' }}
                                                            </div>
                                                            <div class="col-md-4"><strong>Product(s):</strong>
                                                                {{ $appointment->order->product->name ?? 'N/A' }}</div>
                                                        </div>
                                                    </div>

                                                    <div class="border p-2 mb-3">
                                                        <form
                                                            action="{{ route('appointments.updateStatus', $appointment->id) }}"
                                                            method="POST">
                                                            @csrf
                                                            @method('PATCH')
                                                            <div class="row align-items-end">
                                                                <div class="col-md-2">
                                                                    @if ($appointment->status === 'confirmed')
                                                                        <button type="button" class="btn btn-success w-100"
                                                                            disabled>
                                                                            Confirmed
                                                                        </button>
                                                                    @else
                                                                        <button type="submit" name="status"
                                                                            value="confirmed" class="btn btn-primary w-100">
                                                                            Confirm
                                                                        </button>
                                                                    @endif
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label mb-0"><strong>Appointment
                                                                            Date:</strong></label>
                                                                    <input type="date" class="form-control"
                                                                        name="appointment_date"
                                                                        value="{{ $appointment->appointment_date }}"
                                                                        @if ($appointment->status === 'confirmed') disabled @endif>
                                                                </div>

                                                                <div class="col-md-4">
                                                                    <label class="form-label mb-0"><strong>Appointment
                                                                            Time:</strong></label>
                                                                    <input type="time" class="form-control"
                                                                        name="appointment_time"
                                                                        value="{{ $appointment->appointment_time }}"
                                                                        @if ($appointment->status === 'confirmed') disabled @endif>
                                                                </div>

                                                                <div class="col-md-2">
                                                                    @if ($appointment->status !== 'confirmed')
                                                                        <button type="submit"
                                                                            class="btn btn-dark w-100">Update</button>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </form>
                                                    </div>


                                                    <div class="border p-2">
                                                        <label class="form-label"><strong>Notes:</strong></label>
                                                        <textarea class="form-control" name="notes" rows="3" readonly>{{ $appointment->notes ?? 'No notes provided' }}</textarea>
                                                    </div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
