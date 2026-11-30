
@include('admin.Include.header')

<style>
    /* Clickable Enquiry Cards */
    .enquiry-stat {
        cursor: pointer;
        transition: all 0.25s ease;
        user-select: none;
    }

    .enquiry-stat:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.10);
    }

    .enquiry-stat:focus-visible {
        outline: 2px solid #198754;
        outline-offset: 3px;
    }

    .enquiry-stat.active-card {
        outline: 2px solid #198754;
        outline-offset: 2px;
    }

    .enquiry-pagination button {
        border: 1px solid #dee2e6;
        background: #fff;
        padding: 6px 12px;
        margin: 2px;
        border-radius: 4px;
        cursor: pointer;
    }

    .enquiry-pagination button.active {
        background: #198754;
        color: #fff;
        border-color: #198754;
    }

    .enquiry-pagination button:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }

    .enquiry-data-row[hidden] {
        display: none !important;
    }
</style>

<div class="page-content enquiry-page">

    <div class="page-container">
        <div class="container">

            <!-- Page Heading -->
            <div>
                <h1 class="mb-1 dashboard_title">All Enquiries</h1>
                <p class="text-muted mb-0">
                    Review buyer requests, materials and expected prices.
                </p>
            </div>


            @php
                $enquiryCollection = collect($enquiries ?? []);

                $pendingCount = $enquiryCollection->filter(function ($item) {
                    return strtolower(trim((string) ($item->status ?? 'pending'))) === 'pending';
                })->count();

                $inProgressCount = $enquiryCollection->filter(function ($item) {
                    return in_array(
                        strtolower(trim((string) ($item->status ?? ''))),
                        ['in progress', 'processing', 'reviewing']
                    );
                })->count();

                $completedCount = $enquiryCollection->filter(function ($item) {
                    return in_array(
                        strtolower(trim((string) ($item->status ?? ''))),
                        ['completed', 'approved', 'resolved', 'closed']
                    );
                })->count();
            @endphp


            <div class="enquiry-container mt-3">

                <!-- ================================= -->
                <!-- Enquiry Summary Cards -->
                <!-- ================================= -->

                <div class="row g-3 enquiry-summary">

                    <!-- Total Enquiries -->
                    <div class="col-12 col-sm-6 col-xl-4">

                        <div class="enquiry-stat bg-danger bg-opacity-10 active-card"
                            data-enquiry-filter="all"
                            role="button"
                            tabindex="0"
                            title="View all enquiries"
                            aria-label="View all enquiries">

                            <div class="enquiry-stat-icon total bg-danger bg-opacity-10">
                                <i class="fa-solid fa-list text-danger"></i>
                            </div>

                            <div>
                                <p>Total Enquiries</p>
                                <h4>{{ $enquiryCollection->count() }}</h4>
                            </div>

                        </div>

                    </div>


                    <!-- Pending Enquiries -->
                    <div class="col-12 col-sm-6 col-xl-4">

                        <div class="enquiry-stat bg-warning bg-opacity-10"
                            data-enquiry-filter="pending"
                            role="button"
                            tabindex="0"
                            title="View pending enquiries"
                            aria-label="View pending enquiries">

                            <div class="enquiry-stat-icon pending bg-warning bg-opacity-10">
                                <i class="fa-solid fa-clock text-warning"></i>
                            </div>

                            <div>
                                <p>Pending</p>
                                <h4>{{ $pendingCount }}</h4>
                            </div>

                        </div>

                    </div>


                    <!-- Completed Enquiries -->
                    <div class="col-12 col-sm-6 col-xl-4">

                        <div class="enquiry-stat bg-success bg-opacity-10"
                            data-enquiry-filter="completed"
                            role="button"
                            tabindex="0"
                            title="View completed enquiries"
                            aria-label="View completed enquiries">

                            <div class="enquiry-stat-icon completed bg-success bg-opacity-10">
                                <i class="fa-solid fa-circle-check text-success"></i>
                            </div>

                            <div>
                                <p>Completed</p>
                                <h4>{{ $completedCount }}</h4>
                            </div>

                        </div>

                    </div>

                </div>


                <!-- ================================= -->
                <!-- Enquiry Filters -->
                <!-- ================================= -->

                <div class="card mb-4 mt-3">

                    <div class="card-body">

                        <div class="row g-3 align-items-end card_filters_form">

                            <!-- Status Filter -->
                            <div class="col-md-3">

                                <label for="enquiry-status-filter" class="form-label">
                                    Enquiry Status
                                </label>

                                <select class="form-select" id="enquiry-status-filter">

                                    <option value="">All Statuses</option>
                                    <option value="pending">Pending</option>
                                    <option value="in-progress">In Progress</option>
                                    <option value="completed">Completed</option>
                                    <option value="rejected">Rejected</option>

                                </select>

                            </div>


                            <!-- Start Date -->
                            <div class="col-md-3">

                                <label for="enquiry-start-date" class="form-label">
                                    Start Date
                                </label>

                                <input type="date"
                                    class="form-control"
                                    id="enquiry-start-date">

                            </div>


                            <!-- End Date -->
                            <div class="col-md-3">

                                <label for="enquiry-end-date" class="form-label">
                                    End Date
                                </label>

                                <input type="date"
                                    class="form-control"
                                    id="enquiry-end-date">

                            </div>


                            <!-- Filter and Reset -->
                            <div class="col-md-3">

                                <label class="form-label d-none d-md-block">&nbsp;</label>

                                <div class="d-flex gap-2">

                                    <button type="button"
                                        class="btn btn-success"
                                        id="enquiry-filter-btn">

                                        <i class="fa-solid fa-filter me-1"></i>
                                        Filter

                                    </button>

                                    <button type="button"
                                        class="btn btn-outline-secondary"
                                        id="enquiry-reset-btn">

                                        <i class="fa-solid fa-rotate-left me-1"></i>
                                        Reset

                                    </button>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <!-- ================================= -->
                <!-- Enquiry Table Card -->
                <!-- ================================= -->

                <div class="enquiry-card">


                    <!-- Table Controls -->
                    <div class="enquiry-table-controls">

                        <div class="enquiry-length">

                            <label for="enquiry-page-size">Show</label>

                            <select class="enquiry-control"
                                id="enquiry-page-size">

                                <option value="10">10</option>
                                <option value="25">25</option>
                                <option value="50">50</option>
                                <option value="100">100</option>
                                <option value="all">All</option>

                            </select>

                            <span>entries</span>

                        </div>


                        <!-- Search -->
                        <div class="enquiry-search">

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <input type="search"
                                class="enquiry-control"
                                id="enquiry-search-input"
                                placeholder="Search enquiries..."
                                aria-label="Search enquiries">

                        </div>

                    </div>


                    <!-- ================================= -->
                    <!-- Enquiry Table -->
                    <!-- ================================= -->

                    <div class="table-responsive enquiry-table-wrapper">

                        <table class="table enquiry-table align-middle mb-0"
                            id="textile-enquiry-table">

                            <thead>

                                <tr>
                                    <th>Enquiry ID</th>
                                    <th>Buyer</th>
                                    <th>Material</th>
                                    <th>Quantity</th>
                                    <th>Expected Price</th>
                                    <th>Status</th>
                                    <th>Date Submitted</th>
                                </tr>

                            </thead>


                            <tbody id="enquiry-table-body">

                                @forelse($enquiryCollection as $e)

                                    @php
                                        $enquiryStatus = strtolower(trim((string) ($e->status ?? 'pending')));

                                        $statusClass = match ($enquiryStatus) {
                                            'pending' => 'pending',

                                            'in progress', 'processing', 'reviewing' => 'progress',

                                            'completed', 'approved', 'resolved', 'closed' => 'completed',

                                            'rejected', 'cancelled', 'declined' => 'rejected',

                                            default => 'other',
                                        };

                                        $filterStatus = match ($enquiryStatus) {
                                            'pending' => 'pending',

                                            'in progress', 'processing', 'reviewing' => 'in-progress',

                                            'completed', 'approved', 'resolved', 'closed' => 'completed',

                                            'rejected', 'cancelled', 'declined' => 'rejected',

                                            default => 'other',
                                        };

                                        $materialName = optional(
                                            \App\Models\Material::find($e->material_id)
                                        )->name ?? '-';

                                        $buyerName = optional($e->user)->name
                                            ?? 'User #'.$e->user_id;

                                        $submittedDate = $e->created_at?->format('d M Y') ?? '-';

                                        $searchText = strtolower(
                                            $e->id . ' ' .
                                            $buyerName . ' ' .
                                            $materialName . ' ' .
                                            ($e->quantity ?? '') . ' ' .
                                            ($e->expected_price ?? '') . ' ' .
                                            $enquiryStatus
                                        );
                                    @endphp


                                    <tr class="enquiry-data-row"
                                        data-status="{{ $enquiryStatus }}"
                                        data-filter-status="{{ $filterStatus }}"
                                        data-date="{{ $e->created_at?->format('Y-m-d') }}"
                                        data-search="{{ $searchText }}">


                                        <!-- Enquiry ID -->
                                        <td data-label="Enquiry ID">

                                            <span class="enquiry-id">
                                                #{{ $e->id }}
                                            </span>

                                        </td>


                                        <!-- Buyer -->
                                        <td data-label="Buyer">

                                            <div class="enquiry-buyer">

                                                <span class="enquiry-avatar">
                                                    {{ strtoupper(substr($buyerName, 0, 1)) }}
                                                </span>

                                                <span class="enquiry-user">
                                                    {{ $buyerName }}
                                                </span>

                                            </div>

                                        </td>


                                        <!-- Material -->
                                        <td data-label="Material">

                                            <span class="enquiry-material">
                                                {{ $materialName }}
                                            </span>

                                        </td>


                                        <!-- Quantity -->
                                        <td data-label="Quantity">
                                            {{ $e->quantity ?? '-' }}
                                        </td>


                                        <!-- Expected Price -->
                                        <td data-label="Expected Price">

                                            <span class="enquiry-price">
                                                ${{ number_format((float) ($e->expected_price ?? 0), 2) }}
                                            </span>

                                        </td>


                                        <!-- Status -->
                                        <td data-label="Status">

                                            <span class="enquiry-status status-{{ $statusClass }}">

                                                <span class="status-dot"></span>

                                                {{ ucfirst($enquiryStatus) }}

                                            </span>

                                        </td>


                                        <!-- Date -->
                                        <td data-label="Date Submitted">

                                            <span class="enquiry-date">
                                                {{ $submittedDate }}
                                            </span>

                                        </td>

                                    </tr>

                                @empty

                                    <tr class="enquiry-empty-row">

                                        <td colspan="7">

                                            <div class="enquiry-empty">

                                                <i class="fa-solid fa-inbox"></i>

                                                <h5>No enquiries yet</h5>

                                                <p>
                                                    Buyer enquiries will appear here when submitted.
                                                </p>

                                            </div>

                                        </td>

                                    </tr>

                                @endforelse

                            </tbody>

                        </table>


                        <!-- No Search Results -->
                        <div class="enquiry-no-results"
                            id="enquiry-no-results"
                            hidden>

                            <i class="fa-solid fa-magnifying-glass"></i>

                            <p>No enquiries match your search.</p>

                        </div>

                    </div>


                    <!-- Table Footer -->
                    <div class="enquiry-table-footer">

                        <span id="enquiry-table-info">
                            Showing 0 entries
                        </span>

                        <div class="enquiry-pagination"
                            id="enquiry-pagination">
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ====================================== -->
<!-- Enquiry Filtering, Cards and Pagination -->
<!-- ====================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const page = document.querySelector('.enquiry-page');

    if (!page) return;


    // Elements
    const tableBody = page.querySelector('#enquiry-table-body');

    const searchInput = page.querySelector('#enquiry-search-input');

    const pageSizeSelect = page.querySelector('#enquiry-page-size');

    const statusFilter = page.querySelector('#enquiry-status-filter');

    const startDate = page.querySelector('#enquiry-start-date');

    const endDate = page.querySelector('#enquiry-end-date');

    const filterButton = page.querySelector('#enquiry-filter-btn');

    const resetButton = page.querySelector('#enquiry-reset-btn');

    const info = page.querySelector('#enquiry-table-info');

    const pagination = page.querySelector('#enquiry-pagination');

    const noResults = page.querySelector('#enquiry-no-results');

    const cards = page.querySelectorAll('[data-enquiry-filter]');


    if (
        !tableBody ||
        !searchInput ||
        !pageSizeSelect ||
        !statusFilter ||
        !startDate ||
        !endDate ||
        !info ||
        !pagination
    ) {
        return;
    }


    // Get actual enquiry rows
    const rows = Array.from(
        tableBody.querySelectorAll('tr.enquiry-data-row')
    );


    let currentPage = 1;


    // ======================================
    // Highlight Selected Card
    // ======================================

    function updateActiveCard(selectedFilter) {

        cards.forEach(function (card) {

            card.classList.toggle(
                'active-card',
                card.dataset.enquiryFilter === selectedFilter
            );

        });

    }


    // ======================================
    // Check Enquiry Filters
    // ======================================

    function checkFilters(row) {

        const query = searchInput.value.trim().toLowerCase();

        const selectedStatus = statusFilter.value.toLowerCase();

        const fromDate = startDate.value;

        const toDate = endDate.value;


        const rowSearch = (row.dataset.search || '').toLowerCase();

        const rowStatus = (row.dataset.filterStatus || '').toLowerCase();

        const rowDate = row.dataset.date || '';


        // Search
        const matchesSearch =
            !query || rowSearch.includes(query);


        // Status
        const matchesStatus =
            !selectedStatus || rowStatus === selectedStatus;


        // Start Date
        const matchesStartDate =
            !fromDate || (rowDate && rowDate >= fromDate);


        // End Date
        const matchesEndDate =
            !toDate || (rowDate && rowDate <= toDate);


        return (
            matchesSearch &&
            matchesStatus &&
            matchesStartDate &&
            matchesEndDate
        );

    }


    // ======================================
    // Pagination Button
    // ======================================

    function addPaginationButton(label, pageNumber, disabled, active) {

        const button = document.createElement('button');

        button.type = 'button';

        button.textContent = label;

        button.disabled = disabled;


        if (active) {
            button.classList.add('active');
        }


        button.addEventListener('click', function () {

            currentPage = pageNumber;

            renderTable();

        });


        pagination.appendChild(button);

    }


    // ======================================
    // Render Enquiry Table
    // ======================================

    function renderTable() {

        const filteredRows = rows.filter(function (row) {

            return checkFilters(row);

        });


        const total = filteredRows.length;


        // Page Size
        const pageSize = pageSizeSelect.value === 'all'
            ? Math.max(total, 1)
            : parseInt(pageSizeSelect.value, 10);


        const totalPages = Math.max(
            1,
            Math.ceil(total / pageSize)
        );


        // Prevent invalid page number
        currentPage = Math.min(currentPage, totalPages);


        const startIndex = (currentPage - 1) * pageSize;

        const endIndex = Math.min(
            startIndex + pageSize,
            total
        );


        // Hide all rows first
        rows.forEach(function (row) {

            row.hidden = true;

        });


        // Display current page rows
        filteredRows.slice(startIndex, endIndex).forEach(function (row) {

            row.hidden = false;

        });


        // No Results Message
        if (noResults) {

            noResults.hidden = total !== 0 || rows.length === 0;

        }


        // Table Information
        if (total === 0) {

            info.textContent = 'Showing 0 entries';

        } else {

            info.textContent =
                'Showing ' +
                (startIndex + 1) +
                ' to ' +
                endIndex +
                ' of ' +
                total +
                ' entries';

        }


        // Clear Pagination
        pagination.replaceChildren();


        // Previous Button
        addPaginationButton(
            '‹',
            Math.max(1, currentPage - 1),
            currentPage === 1 || total === 0,
            false
        );


        // Page Numbers
        for (let number = 1; number <= totalPages; number++) {

            addPaginationButton(
                String(number),
                number,
                false,
                number === currentPage
            );

        }


        // Next Button
        addPaginationButton(
            '›',
            Math.min(totalPages, currentPage + 1),
            currentPage === totalPages || total === 0,
            false
        );

    }


    // ======================================
    // Clickable Summary Cards
    // ======================================

    cards.forEach(function (card) {

        function applyCardFilter() {

            const selectedFilter = card.dataset.enquiryFilter;


            // Clear search and date filters
            searchInput.value = '';

            startDate.value = '';

            endDate.value = '';

            endDate.min = '';

            startDate.max = '';


            // Set status filter
            statusFilter.value =
                selectedFilter === 'all' ? '' : selectedFilter;


            // Highlight selected card
            updateActiveCard(selectedFilter);


            // Reset page
            currentPage = 1;


            // Render table
            renderTable();


            // Scroll to table
            page.querySelector('#textile-enquiry-table').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        }


        // Mouse click
        card.addEventListener('click', applyCardFilter);


        // Keyboard support
        card.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                applyCardFilter();

            }

        });

    });


    // ======================================
    // Search
    // ======================================

    searchInput.addEventListener('input', function () {

        currentPage = 1;

        updateActiveCard('');

        renderTable();

    });


    // ======================================
    // Status Filter
    // ======================================

    statusFilter.addEventListener('change', function () {

        currentPage = 1;

        updateActiveCard(statusFilter.value || 'all');

        renderTable();

    });


    // ======================================
    // Start Date
    // ======================================

    startDate.addEventListener('change', function () {

        endDate.min = startDate.value || '';

        if (
            endDate.value &&
            startDate.value > endDate.value
        ) {
            endDate.value = '';
        }

        currentPage = 1;

        updateActiveCard('');

        renderTable();

    });


    // ======================================
    // End Date
    // ======================================

    endDate.addEventListener('change', function () {

        startDate.max = endDate.value || '';

        if (
            startDate.value &&
            endDate.value < startDate.value
        ) {
            startDate.value = '';
        }

        currentPage = 1;

        updateActiveCard('');

        renderTable();

    });


    // ======================================
    // Apply Filter Button
    // ======================================

    if (filterButton) {

        filterButton.addEventListener('click', function () {

            currentPage = 1;

            updateActiveCard('');

            renderTable();

        });

    }


    // ======================================
    // Page Size
    // ======================================

    pageSizeSelect.addEventListener('change', function () {

        currentPage = 1;

        renderTable();

    });


    // ======================================
    // Reset All Filters
    // ======================================

    if (resetButton) {

        resetButton.addEventListener('click', function () {

            searchInput.value = '';

            statusFilter.value = '';

            startDate.value = '';

            endDate.value = '';

            startDate.removeAttribute('max');

            endDate.removeAttribute('min');


            currentPage = 1;


            // Select Total Enquiries card
            updateActiveCard('all');


            // Display all enquiries
            renderTable();

        });

    }


    // ======================================
    // Initial Table
    // ======================================

    updateActiveCard('all');

    renderTable();

});
</script>

@include('admin.Include.footer')
