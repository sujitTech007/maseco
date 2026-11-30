
@include('admin.Include.header')

<div class="page-content payments-page">
    <div class="page-container">
        <div class="container">

            <div>
                <h1 class="mb-1 dashboard_title">Payment Transactions</h1>
                <p>Review payment status, amounts and transaction references.</p>
            </div>

            @php
                $paymentCollection = collect($payments ?? []);

                $paidPayments = $paymentCollection->filter(function ($payment) {
                    return in_array(strtolower((string) $payment->status), [
                        'paid', 'completed', 'success', 'successful'
                    ]);
                });

                $pendingPayments = $paymentCollection->filter(function ($payment) {
                    return in_array(strtolower((string) $payment->status), [
                        'pending', 'processing'
                    ]);
                });

                $failedPayments = $paymentCollection->filter(function ($payment) {
                    return in_array(strtolower((string) $payment->status), [
                        'failed', 'cancelled', 'rejected'
                    ]);
                });

                $paidAmount = $paidPayments->sum(function ($payment) {
                    return (float) ($payment->amount ?? 0);
                });
            @endphp

            <div class="payments-container p-0">

                {{-- Summary Cards --}}
                <div class="row g-3 payments-summary">

                    {{-- Total Payments --}}
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="payment-stat bg-danger bg-opacity-10 payment-filter-card"
                             data-payment-filter="all"
                             role="button"
                             tabindex="0"
                             style="cursor:pointer;">

                            <div class="payment-stat-icon total bg-danger bg-opacity-10">
                                <i class="fa-solid fa-wallet text-danger"></i>
                            </div>

                            <div>
                                <p>Total Payments</p>
                                <h4>{{ $paymentCollection->count() }}</h4>
                            </div>
                        </div>
                    </div>

                    {{-- Paid Payments --}}
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="payment-stat bg-warning bg-opacity-10 payment-filter-card"
                             data-payment-filter="paid"
                             role="button"
                             tabindex="0"
                             style="cursor:pointer;">

                            <div class="payment-stat-icon paid bg-warning bg-opacity-10">
                                <i class="fa-solid fa-circle-check text-warning"></i>
                            </div>

                            <div>
                                <p>Paid Transactions</p>
                                <h4>{{ $paidPayments->count() }}</h4>
                            </div>
                        </div>
                    </div>

                    {{-- Pending Payments --}}
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="payment-stat bg-success bg-opacity-10 payment-filter-card"
                             data-payment-filter="pending"
                             role="button"
                             tabindex="0"
                             style="cursor:pointer;">

                            <div class="payment-stat-icon pending bg-success bg-opacity-10">
                                <i class="fa-solid fa-clock text-success"></i>
                            </div>

                            <div>
                                <p>Pending Payments</p>
                                <h4>{{ $pendingPayments->count() }}</h4>
                            </div>
                        </div>
                    </div>

                    {{-- Failed Payments --}}
                    <div class="col-12 col-sm-6 col-xl-3">
                        <div class="payment-stat bg-primary bg-opacity-10 payment-filter-card"
                             data-payment-filter="failed"
                             role="button"
                             tabindex="0"
                             style="cursor:pointer;">

                            <div class="payment-stat-icon failed bg-primary bg-opacity-10">
                                <i class="fa-solid fa-triangle-exclamation text-primary"></i>
                            </div>

                            <div>
                                <p>Failed Payments</p>
                                <h4>{{ $failedPayments->count() }}</h4>
                            </div>
                        </div>
                    </div>

                </div>

                {{-- Payment Filters --}}
                <div class="payments-card-heading d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3 card w-100 p-3">

                    <div class="d-flex flex-wrap align-items-center gap-2">

                        {{-- Payment Status --}}
                        <select class="form-select"
                                id="payments-status-filter"
                                style="width:165px;">

                            <option value="">All Statuses</option>
                            <option value="paid">Paid</option>
                            <option value="pending">Pending</option>
                            <option value="completed">Completed</option>
                            <option value="failed">Failed</option>
                            <option value="refunded">Refunded</option>
                        </select>

                        {{-- Payment Method --}}
                        <select class="form-select"
                                id="payments-method-filter"
                                style="width:165px;">

                            <option value="">All Methods</option>
                            <option value="card">Card</option>
                            <option value="bank_transfer">Bank Transfer</option>
                            <option value="paypal">PayPal</option>
                            <option value="other">Other</option>
                        </select>

                        {{-- Start Date --}}
                        <input type="date"
                               class="form-control"
                               id="payments-start-date"
                               style="width:155px;">

                        {{-- End Date --}}
                        <input type="date"
                               class="form-control"
                               id="payments-end-date"
                               style="width:155px;">

                        {{-- Filter --}}
                        <button type="button"
                                class="btn btn-outline-success"
                                id="payments-filter-btn">
                            <i class="ri-filter-3-line me-1"></i> Filter
                        </button>

                        {{-- Reset --}}
                        <button type="button"
                                class="btn btn-outline-secondary"
                                id="payments-reset-btn">
                            Reset
                        </button>

                        {{-- Record Count --}}
                        <span class="payments-record-count" id="payments-record-count">
                            {{ $paymentCollection->count() }}
                            {{ $paymentCollection->count() === 1 ? 'record' : 'records' }}
                        </span>

                    </div>
                </div>

                {{-- Payments Table --}}
                <div class="payments-card">

                    {{-- Table Controls --}}
                    <div class="payments-controls">

                        <div class="payments-page-size">
                            <label for="payments-page-size">Show</label>

                            <select id="payments-page-size" class="payments-input">
                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">All</option>
                            </select>

                            <span>entries</span>
                        </div>

                        <div class="payments-search">
                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="search"
                                   id="payments-search-input"
                                   class="payments-input"
                                   placeholder="Search payments..."
                                   aria-label="Search payments">
                        </div>

                    </div>

                    {{-- Table --}}
                    <div class="table-responsive payments-table-wrapper">

                        <table class="table payments-table align-middle mb-0"
                               id="payment-table">

                            <thead>
                                <tr>
                                    <th>Payment ID</th>
                                    <th>Order ID</th>
                                    <th>Order UID</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Amount</th>
                                    <th>Provider</th>
                                    <th>Transaction ID</th>
                                    <th>Date &amp; Time</th>
                                </tr>
                            </thead>

                            <tbody id="payments-table-body">

                                @forelse($paymentCollection as $p)

                                    @php
                                        $paymentStatus = strtolower(
                                            trim((string) ($p->status ?? 'pending'))
                                        );

                                        $paymentStatusClass = match ($paymentStatus) {
                                            'paid', 'completed', 'success', 'successful' => 'paid',
                                            'pending', 'processing' => 'pending',
                                            'failed', 'cancelled', 'rejected' => 'failed',
                                            'refunded' => 'refunded',
                                            default => 'other',
                                        };

                                        $order = $p->order;

                                        $customerName = optional($order?->user)->name
                                            ?? 'User #'.($order?->user_id ?? '—');

                                        $providerName = strtoupper(
                                            (string) ($p->provider ?? '—')
                                        );

                                        $transactionId = $p->transaction_id ?? '—';

                                        $paymentMethod = strtolower(
                                            trim((string) ($p->payment_method ?? $p->provider ?? 'other'))
                                        );

                                        $paymentDate = $p->created_at?->format('Y-m-d') ?? '';
                                    @endphp

                                    <tr class="payment-data-row"
                                        data-status="{{ $paymentStatus }}"
                                        data-method="{{ $paymentMethod }}"
                                        data-date="{{ $paymentDate }}">

                                        <td data-label="Payment ID">
                                            <span class="payment-id">
                                                #{{ $p->id }}
                                            </span>
                                        </td>

                                        <td data-label="Order ID">
                                            #{{ $order?->id ?? $p->order_id ?? '—' }}
                                        </td>

                                        <td data-label="Order UID">
                                            <span class="payment-order">
                                                {{ $p->order?->uid ?? (filled($p->order_id) ? 'ORD' . str_pad((string) $p->order_id, 4, '0', STR_PAD_LEFT) : '—') }}
                                            </span>
                                        </td>

                                        <td data-label="Customer">
                                            <div class="payment-customer">

                                                <span class="payment-avatar">
                                                    {{ strtoupper(substr($customerName, 0, 1)) }}
                                                </span>

                                                <span class="payment-customer-name">
                                                    {{ $customerName }}
                                                </span>

                                            </div>
                                        </td>

                                        <td data-label="Status">
                                            <span class="payment-status status-{{ $paymentStatusClass }}">
                                                <span class="payment-status-dot"></span>
                                                {{ ucfirst($paymentStatus) }}
                                            </span>
                                        </td>

                                        <td data-label="Amount">
                                            <span class="payment-amount">
                                                ${{ number_format((float) ($p->amount ?? 0), 2) }}
                                            </span>
                                        </td>

                                        <td data-label="Provider">
                                            <span class="payment-provider">
                                                {{ $providerName }}
                                            </span>
                                        </td>

                                        <td data-label="Transaction ID">
                                            <code class="payment-transaction">
                                                {{ $transactionId }}
                                            </code>
                                        </td>

                                        <td data-label="Date &amp; Time">
                                            <span class="payment-date">
                                                {{ $p->created_at?->format('d M Y, H:i') ?? '—' }}
                                            </span>
                                        </td>

                                    </tr>

                                @empty

                                    <tr class="payment-empty-row">
                                        <td colspan="9">
                                            <div class="payments-empty">
                                                <i class="fa-solid fa-wallet"></i>
                                                <h5>No payment records yet</h5>
                                                <p>Payment transactions will appear here when available.</p>
                                            </div>
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>
                        </table>

                        {{-- No Results --}}
                        <div class="payments-no-results" id="payments-no-results" hidden>
                            <i class="fa-solid fa-magnifying-glass"></i>
                            <p>No payments match your search.</p>
                        </div>

                    </div>

                    {{-- Table Footer --}}
                    <div class="payments-table-footer">

                        <span id="payments-table-info">
                            Showing 0 entries
                        </span>

                        <div class="payments-pagination" id="payments-pagination"></div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@include('admin.Include.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.payments-page');

    if (!page) return;

    const tbody = page.querySelector('#payments-table-body');

    const search = page.querySelector('#payments-search-input');
    const sizeSelect = page.querySelector('#payments-page-size');

    const statusFilter = page.querySelector('#payments-status-filter');
    const methodFilter = page.querySelector('#payments-method-filter');

    const startDate = page.querySelector('#payments-start-date');
    const endDate = page.querySelector('#payments-end-date');

    const filterButton = page.querySelector('#payments-filter-btn');
    const resetButton = page.querySelector('#payments-reset-btn');

    const info = page.querySelector('#payments-table-info');
    const pagination = page.querySelector('#payments-pagination');
    const noResults = page.querySelector('#payments-no-results');
    const recordCount = page.querySelector('#payments-record-count');

    const cards = page.querySelectorAll('[data-payment-filter]');

    if (!tbody || !search || !sizeSelect) return;

    const rows = Array.from(
        tbody.querySelectorAll('.payment-data-row')
    );

    let currentPage = 1;
    let activeCardFilter = 'all';

    function normalize(value) {
        return String(value || '').trim().toLowerCase();
    }

    function getFilteredRows() {

        const query = normalize(search.value);
        const selectedStatus = normalize(statusFilter.value);
        const selectedMethod = normalize(methodFilter.value);

        const fromDate = startDate.value;
        const toDate = endDate.value;

        return rows.filter(function (row) {

            const status = normalize(row.dataset.status);
            const method = normalize(row.dataset.method);
            const date = row.dataset.date || '';

            const rowText = row.textContent.toLowerCase();

            let show = true;

            // Summary card filter
            if (activeCardFilter === 'paid') {
                show = ['paid', 'completed', 'success', 'successful'].includes(status);
            }

            else if (activeCardFilter === 'pending') {
                show = ['pending', 'processing'].includes(status);
            }

            else if (activeCardFilter === 'failed') {
                show = ['failed', 'cancelled', 'rejected'].includes(status);
            }

            // Search
            if (query && !rowText.includes(query)) {
                show = false;
            }

            // Payment status
            if (selectedStatus) {

                const paidStatuses = ['paid', 'completed', 'success', 'successful'];

                if (selectedStatus === 'paid') {
                    if (!paidStatuses.includes(status)) show = false;
                } else if (status !== selectedStatus) {
                    show = false;
                }
            }

            // Payment method
            if (selectedMethod) {

                if (selectedMethod === 'other') {

                    if (['card', 'bank_transfer', 'paypal'].includes(method)) {
                        show = false;
                    }

                } else if (method !== selectedMethod) {
                    show = false;
                }
            }

            // Start date
            if (fromDate && (!date || date < fromDate)) {
                show = false;
            }

            // End date
            if (toDate && (!date || date > toDate)) {
                show = false;
            }

            return show;

        });
    }

    function addPaginationButton(label, targetPage, disabled, active) {

        const button = document.createElement('button');

        button.type = 'button';
        button.textContent = label;
        button.disabled = disabled;

        if (active) {
            button.classList.add('active');
        }

        button.addEventListener('click', function () {

            currentPage = targetPage;
            renderTable();

        });

        pagination.appendChild(button);
    }

    function renderTable() {

        const filteredRows = getFilteredRows();

        const total = filteredRows.length;

        const pageSize = sizeSelect.value === 'all'
            ? Math.max(total, 1)
            : parseInt(sizeSelect.value, 10);

        const totalPages = Math.max(1, Math.ceil(total / pageSize));

        currentPage = Math.min(currentPage, totalPages);

        const start = (currentPage - 1) * pageSize;
        const end = Math.min(start + pageSize, total);

        // Hide all rows
        rows.forEach(function (row) {
            row.hidden = true;
        });

        // Show current page rows
        filteredRows.slice(start, end).forEach(function (row) {
            row.hidden = false;
        });

        // No results
        if (noResults) {
            noResults.hidden = total !== 0 || rows.length === 0;
        }

        // Record count
        if (recordCount) {
            recordCount.textContent = total + (total === 1 ? ' record' : ' records');
        }

        // Table information
        info.textContent = total === 0
            ? 'Showing 0 entries'
            : 'Showing ' + (start + 1) + ' to ' + end + ' of ' + total + ' entries';

        // Pagination
        pagination.replaceChildren();

        addPaginationButton(
            '‹',
            Math.max(1, currentPage - 1),
            currentPage === 1,
            false
        );

        for (let i = 1; i <= totalPages; i++) {

            addPaginationButton(
                String(i),
                i,
                false,
                i === currentPage
            );

        }

        addPaginationButton(
            '›',
            Math.min(totalPages, currentPage + 1),
            currentPage === totalPages || total === 0,
            false
        );
    }

    // Summary cards
    cards.forEach(function (card) {

        function activateCard() {

            activeCardFilter = card.dataset.paymentFilter;

            // Reset other filters
            search.value = '';
            statusFilter.value = '';
            methodFilter.value = '';
            startDate.value = '';
            endDate.value = '';

            currentPage = 1;

            renderTable();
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
    search.addEventListener('input', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    // Page size
    sizeSelect.addEventListener('change', function () {
        currentPage = 1;
        renderTable();
    });

    // Filter button
    filterButton.addEventListener('click', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    // Status and method
    statusFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    methodFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    // Dates
    startDate.addEventListener('change', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    endDate.addEventListener('change', function () {
        activeCardFilter = 'all';
        currentPage = 1;
        renderTable();
    });

    // Reset
    resetButton.addEventListener('click', function () {

        activeCardFilter = 'all';

        search.value = '';
        statusFilter.value = '';
        methodFilter.value = '';
        startDate.value = '';
        endDate.value = '';

        sizeSelect.value = '10';

        currentPage = 1;

        renderTable();
    });

    // Initial load
    renderTable();

});
</script>
