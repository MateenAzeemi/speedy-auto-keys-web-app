@extends('layouts/contentNavbarLayout')

@section('title', 'Payout Management')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Payout Requests</h5>
            </div>

            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                @if(session('error'))
                <div class="alert alert-danger alert-dismissible" role="alert">
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Payout ID</th>
                                <th>Locksmith</th>
                                <th>Amount</th>
                                <th>Payment Method</th>
                                <th>Status</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @if($payouts->isEmpty())
                            <tr>
                                <td colspan="6" class="text-center text-muted">No payout requests found</td>
                            </tr>
                            @else
                            @foreach ($payouts as $payout)
                            <tr>
                                <td>{{ $payout->id }}</td>
                                <td>{{ $payout->locksmith->name }}</td>
                                <td>${{ number_format($payout->amount, 2) }}</td>
                                <td>{{ ucfirst($payout->payment_method) }}</td>
                                <td>
                                    <span class="badge 
                                        @if($payout->status == 'pending') bg-warning
                                        @elseif($payout->status == 'approved') bg-success
                                        @elseif($payout->status == 'rejected') bg-danger
                                        @endif">
                                        {{ ucfirst($payout->status) }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @if($payout->status == 'pending')
                                    <form action="{{ route('admin.payout.approve', $payout->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm">
                                            <i class="bx bx-check"></i> Approve
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.payout.reject', $payout->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bx bx-x"></i> Reject
                                        </button>
                                    </form>
                                    @else
                                    <span class="text-muted">No Actions</span>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                            @endif
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection