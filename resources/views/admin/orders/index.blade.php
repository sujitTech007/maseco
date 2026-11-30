
@include('admin.Include.header')

<div class="page-content orders-page">
    <div class="page-container">
        <div class="container">

            <div>
                <h1 class="mb-1 dashboard_title">All Orders</h1>
                <p class="text-muted mb-0">Manage and track all customer orders.</p>
            </div>

            @php
                $allOrders = collect($orders ?? []);

                $totalOrders = $allOrders->count();

                $pendingOrders = $allOrders->filter(function ($order) {
                    return strtolower((string) ($order->status ?? '')) === 'pending';
                })->count();

                $completedOrders = $allOrders->filter(function ($order) {
                    return in_array(
                        strtolower((string) ($order->status ?? '')),
                        ['completed', 'delivered']
                    );
                })->count();
            @endphp

            <!-- Summary Cards -->
            <div class="orders-summary mt-3">

                <div class="orders-summary-card bg-danger bg-opacity-10"
                     data-order-card-filter="all"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="orders-summary-icon bg-danger bg-opacity-10">
                        <i class="fa-solid fa-bag-shopping text-danger"></i>
                    </div>

                    <div>
                        <p class="orders-summary-label">Total Orders</p>
                        <h4 class="orders-summary-number">{{ $totalOrders }}</h4>
                    </div>
                </div>

                <div class="orders-summary-card bg-warning bg-opacity-10"
                     data-order-card-filter="pending"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="orders-summary-icon pending bg-warning bg-opacity-10">
                        <i class="fa-solid fa-clock text-warning"></i>
                    </div>

                    <div>
                        <p class="orders-summary-label">Pending Orders</p>
                        <h4 class="orders-summary-number">{{ $pendingOrders }}</h4>
                    </div>
                </div>

                <div class="orders-summary-card bg-success bg-opacity-10"
                     data-order-card-filter="completed"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="orders-summary-icon completed bg-success bg-opacity-10">
                        <i class="fa-solid fa-circle-check text-success"></i>
                    </div>

                    <div>
                        <p class="orders-summary-label">Completed Orders</p>
                        <h4 class="orders-summary-number">{{ $completedOrders }}</h4>
                    </div>
                </div>

            </div>

            <!-- Filters -->
            <div class="orders-table-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 mb-4 card">

                <div class="row g-3 align-items-center card_filters_form w-100">

                    <!-- Search -->
                    <div class="col-md-3">
                        <input
                            type="search"
                            class="form-control"
                            id="orders-search-input"
                            placeholder="Search orders..."
                            aria-label="Search orders">
                    </div>

                    <!-- Order Status -->
                    <div class="col">
                        <select class="form-select" id="orders-status-filter">
                            <option value="">All Order Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="processing">Processing</option>
                            <option value="shipped">Shipped</option>
                            <option value="delivered">Delivered</option>
                            <option value="completed">Completed</option>
                            <option value="cancelled">Cancelled</option>
                        </select>
                    </div>

                    <!-- Payment Status -->
                    <div class="col">
                        <select class="form-select" id="orders-payment-filter">
                            <option value="">All Payment Statuses</option>
                            <option value="pending">Pending</option>
                            <option value="paid">Paid</option>
                            <option value="failed">Failed</option>
                            <option value="refunded">Refunded</option>
                        </select>
                    </div>

                    <!-- Start Date -->
                    <div class="col">
                        <input
                            type="date"
                            class="form-control"
                            id="orders-start-date"
                            aria-label="Start date">
                    </div>

                    <!-- End Date -->
                    <div class="col">
                        <input
                            type="date"
                            class="form-control"
                            id="orders-end-date"
                            aria-label="End date">
                    </div>

                    <!-- Filter Button -->
                    <div class="col">
                        <button
                            type="button"
                            class="btn btn-outline-success w-100"
                            id="orders-filter-btn">
                            Filter
                        </button>
                    </div>

                </div>
            </div>

            <!-- Orders Table -->
            <div class="orders-table-card">

                <div class="table-responsive">
                    <table class="table orders-table table-hover mb-0"
                           id="orders-directory-table">

                        <thead>
                            <tr>
                                <th>Order UID</th>
                                <th>User</th>
                                <th>Material</th>
                                <th>Quantity</th>
                                <th>Amount</th>
                                <th>Status</th>
                                <th>Payment</th>
                                <th>Date</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($allOrders as $o)

                                @php
                                    $orderStatus = strtolower((string) ($o->status ?? 'pending'));
                                    $paymentStatus = strtolower((string) ($o->payment_status ?? 'pending'));

                                    $orderStatusClass = match ($orderStatus) {
                                        'completed', 'delivered' => 'success',
                                        'pending', 'processing' => 'warning',
                                        'cancelled', 'failed', 'rejected' => 'danger',
                                        'shipped', 'dispatched' => 'info',
                                        default => 'neutral',
                                    };

                                    $paymentStatusClass = match ($paymentStatus) {
                                        'paid', 'completed', 'success' => 'success',
                                        'pending', 'unpaid' => 'warning',
                                        'failed', 'refunded' => 'danger',
                                        default => 'neutral',
                                    };

                                    $orderDate = $o->created_at
                                        ? $o->created_at->format('Y-m-d')
                                        : '';
                                @endphp

                                <tr
                                    data-order-status="{{ $orderStatus }}"
                                    data-payment-status="{{ $paymentStatus }}"
                                    data-order-date="{{ $orderDate }}">

                                    <td>
                                        <span class="order-id">
                                            {{ $o->uid ?? ('ORD' . str_pad((string) $o->id, 4, '0', STR_PAD_LEFT)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-user">
                                            {{ optional($o->user)->name ?? 'User '.$o->user_id }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-material">
                                            {{ optional(\App\Models\Material::find($o->material_id))->name ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-quantity">
                                            {{ $o->quantity ?? '—' }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-amount">
                                            ${{ number_format($o->amount ?? 0, 2) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-badge {{ $orderStatusClass }}">
                                            {{ ucfirst($orderStatus) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-badge {{ $paymentStatusClass }}">
                                            {{ ucfirst($paymentStatus) }}
                                        </span>
                                    </td>

                                    <td>
                                        <span class="order-date">
                                            {{ $o->created_at?->format('d M Y') ?? '—' }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr class="orders-empty">
                                    <td colspan="8" class="orders-empty">
                                        <i class="fa-solid fa-inbox"></i>
                                        <strong>No orders found</strong>
                                        There are currently no orders to display.
                                    </td>
                                </tr>

                            @endforelse

                            <!-- No matching results -->
                            <tr id="orders-no-results" style="display:none;">
                                <td colspan="8" class="orders-empty">
                                    <i class="fa-solid fa-inbox"></i>
                                    <strong>No matching orders found</strong>
                                    Try changing your search or filter options.
                                </td>
                            </tr>

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

@include('admin.Include.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const table = document.getElementById('orders-directory-table');

    if (!table) return;

    const searchInput = document.getElementById('orders-search-input');
    const statusFilter = document.getElementById('orders-status-filter');
    const paymentFilter = document.getElementById('orders-payment-filter');
    const startDate = document.getElementById('orders-start-date');
    const endDate = document.getElementById('orders-end-date');
    const filterButton = document.getElementById('orders-filter-btn');

    const summaryCards = document.querySelectorAll('[data-order-card-filter]');

    const rows = Array.from(
        table.querySelectorAll('tbody tr[data-order-status]')
    );

    const noResults = document.getElementById('orders-no-results');

    let activeCardFilter = 'all';

    // Normalize status values
    function normalizeStatus(value) {
        return String(value || '').trim().toLowerCase();
    }

    // Apply all filters
    function applyOrderFilters() {

        const searchTerm = searchInput.value.trim().toLowerCase();
        const selectedStatus = normalizeStatus(statusFilter.value);
        const selectedPayment = normalizeStatus(paymentFilter.value);

        const fromDate = startDate.value;
        const toDate = endDate.value;

        let visibleCount = 0;

        rows.forEach(function (row) {

            const orderStatus = normalizeStatus(row.dataset.orderStatus);
            const paymentStatus = normalizeStatus(row.dataset.paymentStatus);
            const orderDate = row.dataset.orderDate || '';
            const rowText = row.textContent.toLowerCase();

            let showRow = true;

            // Summary card filter
            if (activeCardFilter === 'pending') {
                showRow = orderStatus === 'pending';
            }

            if (activeCardFilter === 'completed') {
                showRow = ['completed', 'delivered'].includes(orderStatus);
            }

            // Search filter
            if (searchTerm && !rowText.includes(searchTerm)) {
                showRow = false;
            }

            // Order status filter
            if (selectedStatus && orderStatus !== selectedStatus) {
                showRow = false;
            }

            // Payment status filter
            if (selectedPayment && paymentStatus !== selectedPayment) {
                showRow = false;
            }

            // Start date filter
            if (fromDate && (!orderDate || orderDate < fromDate)) {
                showRow = false;
            }

            // End date filter
            if (toDate && (!orderDate || orderDate > toDate)) {
                showRow = false;
            }

            row.style.display = showRow ? '' : 'none';

            if (showRow) {
                visibleCount++;
            }
        });

        // Show/hide no results message
        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    // Summary card click
    summaryCards.forEach(function (card) {

        function activateCard() {

            activeCardFilter = card.dataset.orderCardFilter;

            // Clear other filters
            searchInput.value = '';
            statusFilter.value = '';
            paymentFilter.value = '';
            startDate.value = '';
            endDate.value = '';

            // Apply selected card filter
            applyOrderFilters();
        }

        card.addEventListener('click', activateCard);

        card.addEventListener('keydown', function (event) {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                activateCard();
            }
        });
    });

    // Search
    searchInput.addEventListener('input', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    // Filter button
    filterButton.addEventListener('click', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    // Apply filters when dropdowns or dates change
    statusFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    paymentFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    startDate.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    endDate.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyOrderFilters();
    });

    // Initial load
    applyOrderFilters();

});
</script>
