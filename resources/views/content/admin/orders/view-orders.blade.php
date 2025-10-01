@extends('layouts/contentNavbarLayout')

@section('title', 'Orders Management')

@section('content')
 <div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Orders List</h5>
                <!-- Filtering options -->
                <div class="d-flex align-items-center">
                    <label class="me-2"  style="width:170px">Filter by Date:</label>
                    <select id="date-filter" class="form-select form-select-sm" onchange="applyDateFilter(this.value)">
                        <option value="">All</option>
                        <option value="today">Today</option>
                        <option value="this_week">This Week</option>
                        <option value="this_month">This Month</option>
                    </select>
                </div>
            </div>
            <div class="card-body">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif
                <div class="table-responsive">
                    <table class="table table-hover" id="orders-table">
                        <thead class="table-dark">
                            <tr>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('date')">Date</a>
                                    <span id="sort-date" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('product')">Product</a>
                                    <span id="sort-product" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('shipping')">Shipping</a>
                                    <span id="sort-shipping" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('ordered')">Ordered</a>
                                    <span id="sort-ordered" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('shipped')">Shipped</a>
                                    <span id="sort-shipped" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('received')">Received</a>
                                    <span id="sort-received" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('status')">Status</a>
                                    <span id="sort-status" class="ms-1"></span>
                                </th>
                                <th>
                                    <a href="#" class="text-white" onclick="sortTable('appointment')">Appointment</a>
                                    <span id="sort-appointment" class="ms-1"></span>
                                </th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($orders as $order)
                                <tr data-date="{{ $order->created_at->format('Y-m-d') }}" data-ordered="{{ $order->created_at->format('Y-m-d') }}" data-shipped="{{ $order->shipping_date ? \Carbon\Carbon::parse($order->shipping_date)->format('Y-m-d') : 'N/A' }}" data-received="{{ $order->receiving_date ? \Carbon\Carbon::parse($order->receiving_date)->format('Y-m-d') : 'N/A' }}">

                                    <td>{{ $order->created_at }}</td>
                                    <td>{{ $order->product->name ?? 'N/A' }}</td>
                                    <td>{{ $order->shipping_details['shipping_option']['type'] ?? 'N/A' }}</td>
                                    <td>{{ $order->created_at }}</td>
                                    <td>{{ $order->shipping_date ?? 'N/A' }}</td>
                                    <td>{{ $order->receiving_date ?? 'N/A' }}</td>

                                    <td>
                                        @if ($order->status === 'completed')
                                            <span class="badge bg-success">Received</span>
                                        @elseif($order->status === 'confirmed')
                                            <span class="badge bg-warning">Shipped</span>
                                        @elseif($order->status === 'pending')
                                            <span class="badge bg-secondary">Ordered</span>
                                        @endif
                                    </td>

                                    <td>
                                        @if ($order->appointment)
                                            @if ($order->appointment->status === 'confirmed')
                                                <span class="badge bg-success">Confirmed</span>
                                            @else
                                                <span class="badge bg-primary">Unconfirmed</span>
                                            @endif
                                        @else
                                            <span class="badge bg-secondary">No Appointment</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button class="btn btn-sm btn-outline-warning" type="button"
                                            data-bs-toggle="collapse" data-bs-target="#details-{{ $order->id }}">
                                            View More
                                        </button>
                                    </td>
                                </tr>
                                <tr class="collapse" id="details-{{ $order->id }}">
                                    <td colspan="10">
                                        <div class="p-3 border rounded bg-light">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <strong>Customer Name:</strong>
                                                    {{ $order->user->name ?? 'N/A' }}
                                                </div>
                                                <div class="col-md-6">
                                                    <strong>Email Address:</strong>
                                                    {{ $order->user->email ?? 'N/A' }}
                                                </div>
                                            </div>

                                            <div class="border p-2 mb-3">
                                                <div class="row">
                                                    <div class="col-md-2"><strong>Make:</strong>
                                                        {{ $order->product->vehicle_make ?? 'N/A' }}
                                                    </div>
                                                    <div class="col-md-2"><strong>Model:</strong>
                                                        {{ $order->product->vehicle_model ?? 'N/A' }}
                                                    </div>
                                                    <div class="col-md-2"><strong>Year:</strong>
                                                        {{ $order->product->vehicle_year ?? 'N/A' }}
                                                    </div>
                                                    <div class="col-md-2"><strong>Product(s):</strong><br>
                                                        {{ $order->product->name ?? 'N/A' }}
                                                    </div>
                                                    <div class="col-md-2"><strong>Supplier:</strong>
                                                        {{ $order->product->supplier->name ?? 'N/A' }}
                                                    </div>
                                                    <div class="col-md-2"><strong>Supplier Phone:</strong>
                                                        {{ $order->product->supplier->phone ?? 'N/A' }}
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="border p-2 mb-3">
                                                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                                                    @csrf

                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Shipper:</strong></label>
                                                            <input type="text" name="shipper" class="form-control"
                                                                value="{{ old('shipper', $order->shipper) }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Tracking Number:</strong></label>
                                                            <input type="text" name="tracking_number" class="form-control"
                                                                value="{{ old('tracking_number', $order->tracking_number) }}">
                                                        </div>
                                                        <div class="col-md-4 d-flex align-items-end">
                                                            <button type="submit" class="btn btn-primary w-100">Update</button>
                                                        </div>
                                                    </div>

                                                    <div class="row mt-3">
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Ordered:</strong></label>
                                                            <input type="text" class="form-control" value="{{ $order->created_at }}" readonly>
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Shipped:</strong></label>
                                                            <input type="date" name="shipping_date" class="form-control"
                                                                value="{{ old('shipping_date', $order->shipping_date) }}">
                                                        </div>
                                                        <div class="col-md-4">
                                                            <label class="form-label"><strong>Received:</strong></label>
                                                            <input type="date" name="receiving_date" class="form-control"
                                                                value="{{ old('receiving_date', $order->receiving_date) }}">
                                                        </div>
                                                    </div>
                                                </form>
                                            </div>

                                            @if ($order->appointment)
                                                <div class="border p-2 mb-3">
                                                    <div class="row">
                                                        <div class="col-md-12">
                                                            <h6>Appointment Information: </h6>
                                                        </div>
                                                        <div class="col-md-3"><strong>Appointment:</strong>
                                                            {{ $order->appointment->appointment_date ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-3"><strong>Locksmith:</strong>
                                                            {{ $order->locksmith->contact_name ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-3"><strong>Phone:</strong>
                                                            {{ $order->locksmith->business_phone ?? 'N/A' }}
                                                        </div>
                                                        <div class="col-md-3"><strong>Status:</strong>
                                                            @if ($order->appointment->status == 'confirmed')
                                                                <div class="badge badge-success">Confirmed</div>
                                                            @else
                                                                <div class="badge badge-primary">Need Confirmation</div>
                                                            @endif
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="border p-2">
                                                    <label class="form-label"><strong>Notes:</strong></label>
                                                    <textarea class="form-control" name="notes" rows="3" readonly>{{ $order->appointment->notes ?? 'No notes provided' }}</textarea>
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                            @if ($orders->isEmpty())
                                <tr>
                                    <td colspan="9" class="text-center text-muted">No orders found.</td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript for client-side sorting and filtering -->
<script>
    let sortDirections = {
        date: 'asc',
        product: 'asc',
        shipping: 'asc',
        ordered: 'asc',
        shipped: 'asc',
        received: 'asc',
        status: 'asc',
        appointment: 'asc'
    };

    function sortTable(column) {
        const table = document.getElementById('orders-table');
        const tbody = table.tBodies[0];
        const rows = Array.from(tbody.rows).filter(row => !row.classList.contains('collapse'));

        const dir = sortDirections[column] === 'asc' ? 1 : -1;
        sortDirections[column] = sortDirections[column] === 'asc' ? 'desc' : 'asc';

        // Update sort indicators
        Object.keys(sortDirections).forEach(key => {
            document.getElementById(`sort-${key}`).innerHTML = '';
        });
        document.getElementById(`sort-${column}`).innerHTML = sortDirections[column] === 'asc' ? '&#9650;' : '&#9660;';

        rows.sort((a, b) => {
            let aText = a.cells[getColumnIndex(column)].innerText.trim();
            let bText = b.cells[getColumnIndex(column)].innerText.trim();

            // Handle dates
            if (column === 'date' || column === 'ordered' || column === 'shipped' || column === 'received') {
                aText = aText !== 'N/A' ? new Date(aText) : new Date(0);
                bText = bText !== 'N/A' ? new Date(bText) : new Date(0);
                return dir * (aText - bText);
            }

            // Handle status and appointment (sort by badge text)
            if (column === 'status' || column === 'appointment') {
                aText = a.querySelector('.badge') ? a.querySelector('.badge').innerText : '';
                bText = b.querySelector('.badge') ? b.querySelector('.badge').innerText : '';
            }

            return dir * aText.localeCompare(bText);
        });

        rows.forEach(row => tbody.appendChild(row));
        // Re-append collapse rows after their parent
        rows.forEach(row => {
            const collapseId = row.nextElementSibling ? row.nextElementSibling.id : null;
            if (collapseId && collapseId.startsWith('details-')) {
                tbody.appendChild(document.getElementById(collapseId));
            }
        });
    }

    function getColumnIndex(column) {
        const headers = ['date', 'product', 'shipping', 'ordered', 'shipped', 'received', 'status', 'appointment', 'actions'];
        return headers.indexOf(column);
    }

    function applyDateFilter(filter) {
        const today = new Date();
        const rows = document.querySelectorAll('#orders-table tbody tr:not(.collapse)');

        rows.forEach(row => {
            const orderDate = new Date(row.getAttribute('data-date'));
            let show = true;

            if (filter === 'today') {
                show = orderDate.toDateString() === today.toDateString();
            } else if (filter === 'this_week') {
                const weekStart = new Date(today);
                weekStart.setDate(today.getDate() - today.getDay());
                show = orderDate >= weekStart && orderDate <= today;
            } else if (filter === 'this_month') {
                const monthStart = new Date(today.getFullYear(), today.getMonth(), 1);
                show = orderDate >= monthStart && orderDate <= today;
            }

            row.style.display = show ? '' : 'none';
            // Hide/show associated collapse row
            const collapseRow = row.nextElementSibling;
            if (collapseRow && collapseRow.classList.contains('collapse')) {
                collapseRow.style.display = show ? '' : 'none';
            }
        });
    }
</script>
@endsection


{{-- $order->appointment->appointment_date $order->product->name --}}
