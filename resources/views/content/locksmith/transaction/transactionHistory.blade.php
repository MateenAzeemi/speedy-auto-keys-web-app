@extends('layouts/contentNavbarLayout')

@section('title', 'Transaction History')

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Transaction History</h5>
                <div class="text-muted">Total Balance: ${{ number_format($netEarnings, 2) }}</div>

                @foreach (Auth::user()->unreadNotifications as $notification)
                <div class="bs-toast toast fade show bg-primary notification-toast" role="alert"
                    aria-live="assertive" aria-atomic="true" data-id="{{ $notification->id }}">
                    <div class="toast-header">
                        <div class="me-auto fw-medium">Notification</div>
                        <button type="button" class="btn-close mark-as-read" data-bs-dismiss="toast"
                            aria-label="Close" data-id="{{ $notification->id }}">
                        </button>
                    </div>
                    <div class="toast-body">
                        {{ $notification->data['message'] }}
                    </div>
                </div>
                @endforeach

            </div>
            <div class="card-body">

                @if(isset($error))
                <div class="alert alert-danger">
                    <i class="bx bx-error-circle me-2"></i>
                    <strong>Error:</strong> {{ $error }}
                </div>
                @endif

                @if($transactions->isEmpty() && !isset($error))
                <div class="alert alert-warning text-center">
                    <i class="bx bx-info-circle"></i> No transactions found.
                </div>
                @else
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Transaction ID</th>
                                <th>Order ID</th>
                                <th>Payout Status</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Commission</th>
                                <th class="text-end">Net Earnings</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($transactions as $transaction)
                            <tr>
                                <td>{{ $transaction->transaction_id }}</td>
                                <td>{{ $transaction->order_id }}</td>
                                <td>
                                    <span class="badge bg-label-{{ $transaction->payout_status === 'completed' ? 'success' : 'warning' }}">
                                        {{ ucfirst($transaction->payout_status) }}
                                    </span>
                                </td>
                                <td class="text-end">${{ number_format($transaction->amount, 2) }}</td>
                                <td class="text-end">${{ number_format($transaction->commission_fee, 2) }}</td>
                                <td class="text-end">${{ number_format($transaction->amount - $transaction->commission_fee, 2) }}</td>
                                <td>
                                    <span class="badge bg-{{ $transaction->payment_status === 'paid' ? 'success' : 'warning' }}">
                                        {{ ucfirst($transaction->payment_status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="alert alert-primary mt-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="alert-heading mb-0">Available for Payout</h5>
                            <small class="text-muted">Total earnings after commissions</small>
                        </div>
                        <h4 class="mb-0">${{ number_format($netEarnings, 2) }}</h4>
                    </div>
                </div>

                @if ($latestPayout && $latestPayout->status === 'pending')
                <div class="alert alert-warning">
                    <i class="bx bx-time"></i> Your payout request is pending approval.
                </div>

                @elseif ($latestPayout && $latestPayout->status === 'failed')
                <div class="alert alert-danger alert-dismissible" role="alert">
                    <i class="bx bx-x-circle"></i> Your payout request was rejected. You can request again.
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>

                <!-- Show payout button for failed payout -->
                <form action="{{ route('locksmith.payout.request') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-credit-card me-2"></i> Request Payout
                            </button>
                        </div>
                    </div>
                </form>

                @elseif ($canRequestPayout)
                <!-- Show payout button if locksmith can request a payout -->
                <form action="{{ route('locksmith.payout.request') }}" method="POST" class="mt-4">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="payment_method" class="form-label">Payment Method</label>
                            <select name="payment_method" class="form-select" required>
                                <option value="bank_transfer">Bank Transfer</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button type="submit" class="btn btn-primary">
                                <i class="bx bx-credit-card me-2"></i> Request Payout
                            </button>
                        </div>
                    </div>
                </form>

                @else
                <div class="alert alert-warning mt-3">
                    <strong>Note:</strong> Payout requests are only available when your total paid earnings exceed $50.
                </div>
                @endif

                @endif
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll('.mark-as-read').forEach(button => {
            button.addEventListener('click', function() {
                let notificationId = this.getAttribute('data-id');

                fetch("{{ route('notifications.read') }}", {
                        method: "POST",
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}",
                            "Content-Type": "application/json"
                        },
                        body: JSON.stringify({
                            notification_id: notificationId
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            document.querySelector(`.notification-toast[data-id="${notificationId}"]`).remove();
                        }
                    })
                    .catch(error => console.error('Error:', error));
            });
        });
    });
</script>

@endsection