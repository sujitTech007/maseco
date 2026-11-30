
@include('admin.Include.header')

<style>
    /* Clickable buyer cards */
    .buyer-stat-clickable {
        cursor: pointer;
        transition: all 0.25s ease;
        position: relative;
        user-select: none;
    }

    .buyer-stat-clickable:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.10);
    }

    .buyer-stat-clickable:focus-visible {
        outline: 2px solid #198754;
        outline-offset: 3px;
    }

    .buyer-stat-clickable.active-card {
        outline: 2px solid #198754;
        outline-offset: 2px;
    }

    .buyer-stat-clickable:active {
        transform: scale(0.98);
    }

    .buyer-stat-clickable .buyer-stat-label {
        pointer-events: none;
    }

    .buyer-stat-clickable .buyer-stat-value {
        pointer-events: none;
    }
</style>

<div class="page-content buyer-page">

    <div class="page-container">
        <div class="container">

            <!-- Page Heading -->
            <div class="mb-2">
                <h1 class="mb-1 dashboard_title">Registered Buyers</h1>
                <p class="text-muted mb-0">
                    View buyer details and manage account status.
                </p>
            </div>

            @php
                $buyerTotal = $users->count();

                $buyerActive = $users->where('status', '1')->count();

                $buyerInactive = $buyerTotal - $buyerActive;

                $kycMap = $kycMap ?? collect();
            @endphp

            <!-- Buyer Overview Cards -->
            <div class="buyer-overview">

                <!-- Total Buyers -->
                <div class="buyer-stat bg-danger bg-opacity-10 buyer-stat-clickable active-card"
                    data-buyer-filter="all"
                    role="button"
                    tabindex="0"
                    aria-label="Show all buyers"
                    title="View all buyers">

                    <div class="buyer-stat-icon bg-danger bg-opacity-10">
                        <i class="fa-solid fa-users text-danger"></i>
                    </div>

                    <div>
                        <div class="buyer-stat-label">Total Buyers</div>
                        <h4 class="buyer-stat-value">{{ $buyerTotal }}</h4>
                    </div>

                </div>

                <!-- Active Buyers -->
                <div class="buyer-stat bg-warning bg-opacity-10 buyer-stat-clickable"
                    data-buyer-filter="active"
                    role="button"
                    tabindex="0"
                    aria-label="Show active buyers"
                    title="View active buyers">

                    <div class="buyer-stat-icon bg-warning bg-opacity-10">
                        <i class="fa-solid fa-user-plus text-warning"></i>
                    </div>

                    <div>
                        <div class="buyer-stat-label">Active Buyers</div>
                        <h4 class="buyer-stat-value">{{ $buyerActive }}</h4>
                    </div>

                </div>

                <!-- Inactive Buyers -->
                <div class="buyer-stat bg-success bg-opacity-10 buyer-stat-clickable"
                    data-buyer-filter="inactive"
                    role="button"
                    tabindex="0"
                    aria-label="Show inactive buyers"
                    title="View inactive buyers">

                    <div class="buyer-stat-icon bg-success bg-opacity-10">
                        <i class="fa-solid fa-user-slash text-success"></i>
                    </div>

                    <div>
                        <div class="buyer-stat-label">Inactive Buyers</div>
                        <h4 class="buyer-stat-value">{{ $buyerInactive }}</h4>
                    </div>

                </div>

            </div>


            <!-- Search and Filters -->
            <div class="card mb-4">

                <div class="card-body">

                    <div class="row g-3 align-items-end card_filters_form">

                        <!-- Search -->
                        <div class="col-md-3">

                            <label for="buyer-search" class="form-label">
                                Search Buyer
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>

                                <input type="search"
                                    class="form-control"
                                    id="buyer-search"
                                    placeholder="Name, email, mobile...">

                            </div>

                        </div>


                        <!-- Status -->
                        <div class="col">

                            <label for="buyer-status" class="form-label">
                                Status
                            </label>

                            <select class="form-select" id="buyer-status">

                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>

                            </select>

                        </div>


                        <!-- Gender -->
                        <div class="col">

                            <label for="buyer-type" class="form-label">
                                Gender
                            </label>

                            <select class="form-select" id="buyer-type">

                                <option value="">All Genders</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>

                            </select>

                        </div>


                        <!-- Start Date -->
                        <div class="col">

                            <label for="buyer-start-date" class="form-label">
                                Start Date
                            </label>

                            <input type="date"
                                class="form-control"
                                id="buyer-start-date">

                        </div>


                        <!-- End Date -->
                        <div class="col">

                            <label for="buyer-end-date" class="form-label">
                                End Date
                            </label>

                            <input type="date"
                                class="form-control"
                                id="buyer-end-date">

                        </div>


                        <!-- Filter Buttons -->
                        <div class="col d-flex align-items-center gap-2">

                            <button type="button"
                                class="btn btn-success"
                                id="buyer-filter-btn"
                                title="Apply Filters">

                                <i class="fa-solid fa-filter"></i>

                            </button>

                            <button type="button"
                                class="btn btn-outline-secondary"
                                id="buyer-reset-btn"
                                title="Reset Filters">

                                <i class="fa-solid fa-rotate-left"></i>

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Buyers Table -->
            <div class="buyer-panel">

                <div class="buyer-table-wrap">

                    <table class="table table-custom table-centered table-sm table-hover mb-0 dataTable"
                        id="complex-header-datatable"
                        style="width: 100%;">

                        <thead>

                            <tr>
                                <th>S.No</th>
                                <th>Buyer</th>
                                <th>Email</th>
                                <th>Mobile</th>
                                <th>KYC</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>

                        </thead>


                        <tbody>

                            @forelse($users as $user)

                                @php
                                    $userKyc = $kycMap->get($user->id);

                                    $kycStatus = $userKyc->status ?? 'not_submitted';

                                    $kycBadgeMap = [
                                        'approved' => 'success',
                                        'pending' => 'warning',
                                        'rejected' => 'danger',
                                        'not_submitted' => 'danger',
                                        'incomplete' => 'secondary'
                                    ];

                                    $kycBadge = $kycBadgeMap[$kycStatus] ?? 'secondary';

                                    $kycTextMap = [
                                        'approved' => 'Approved',
                                        'pending' => 'Pending',
                                        'rejected' => 'Rejected',
                                        'not_submitted' => 'Not submitted',
                                        'incomplete' => 'Incomplete'
                                    ];

                                    $kycText = $kycTextMap[$kycStatus] ?? ucfirst($kycStatus);
                                @endphp


                                <tr
                                    data-status="{{ $user->status == '1' ? 'active' : 'inactive' }}"
                                    data-type="{{ strtolower(trim((string) ($user->gender ?? ''))) }}"
                                    data-date="{{ $user->created_at?->format('Y-m-d') }}"
                                    data-search="{{ strtolower($user->name . ' ' . $user->email . ' ' . ($user->phone ?? '') . ' ' . ($user->country_code ?? '')) }}">

                                    <!-- Serial Number -->
                                    <td>
                                        <p class="buyer-cell-text">
                                            {{ $loop->iteration }}
                                        </p>
                                    </td>


                                    <!-- Buyer Name -->
                                    <td>
                                        <p class="buyer-name">
                                            {{ $user->name }}
                                        </p>
                                    </td>


                                    <!-- Email -->
                                    <td>
                                        <p class="buyer-cell-text">
                                            {{ $user->email }}
                                        </p>
                                    </td>


                                    <!-- Mobile -->
                                    <td>
                                        <p class="buyer-cell-text">
                                            {{ trim(($user->country_code ?? '') . ' ' . ($user->phone ?? '')) }}
                                        </p>
                                    </td>


                                    <!-- KYC -->
                                    <td>
                                        <span class="badge bg-{{ $kycBadge }} p-1">
                                            {{ $kycText }}
                                        </span>
                                    </td>


                                    <!-- Status Toggle -->
                                    <td>

                                        <div class="d-flex align-items-center flex-wrap">

                                            <div class="form-check form-switch mb-0 form-check-status-toggle">

                                                <input
                                                    class="form-check-input user-status-toggle"
                                                    type="checkbox"
                                                    data-id="{{ $user->id }}"
                                                    {{ $user->status == '1' ? 'checked' : '' }}>

                                            </div>

                                        </div>

                                    </td>


                                    <!-- Actions -->
                                    <td>

                                        <div class="actionBtn d-flex align-items-center justify-content gap-1 td_actions_btns position-relative">

                                            <!-- View Buyer -->
                                            <a href="{{ route('admin.buyer.show', $user->id) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                aria-label="View buyer {{ $user->name }}"
                                                title="View buyer details">

                                                <i class="fa-solid fa-eye"></i>

                                            </a>


                                            @php
                                                $__kycPending = \App\Models\KycSubmission::where('account_type', 'user')
                                                    ->where('account_id', $user->id)
                                                    ->where('status', 'pending')
                                                    ->exists();
                                            @endphp


                                            <!-- Review KYC -->
                                            <a href="{{ route('admin.kyc.index', ['type' => 'user']) }}"
                                                class="kyc-row-action btn btn-outline-info"
                                                aria-label="Review buyer KYC"
                                                title="Review buyer KYC">

                                                <i class="fa-solid fa-id-card"></i>

                                                @if($__kycPending)
                                                    <span class="kyc-pending-badge">1</span>
                                                @endif

                                            </a>

                                        </div>

                                    </td>

                                </tr>


                            @empty

                                <tr>
                                    <td colspan="7" class="buyer-empty">
                                        No buyers found.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>


<!-- ====================================== -->
<!-- Buyer Status Update Script -->
<!-- ====================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    document.querySelectorAll('.user-status-toggle').forEach(function(toggle) {

        toggle.addEventListener('change', async function() {

            const checkbox = this;

            const previousStatus = !checkbox.checked;

            const status = checkbox.checked ? 1 : 0;

            try {

                const response = await fetch(
                    '{{ url("admin/buyer/status") }}/' + encodeURIComponent(checkbox.dataset.id),
                    {
                        method: 'POST',

                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        },

                        body: JSON.stringify({
                            status: status
                        })
                    }
                );

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const result = await response.json();

                if (!result.success) {
                    throw new Error('Status was not updated');
                }

                const row = checkbox.closest('tr');

                if (row) {

                    row.dataset.status = status ? 'active' : 'inactive';

                }

                // Reapply current table filters
                if (typeof filterBuyers === 'function') {
                    filterBuyers();
                }

            } catch (error) {

                checkbox.checked = previousStatus;

                window.alert('Could not update account status. Please try again.');

            }

        });

    });

});

</script>


<!-- ====================================== -->
<!-- Buyer Search, Filters and Clickable Cards -->
<!-- ====================================== -->

<script>

document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('buyer-search');

    const statusFilter = document.getElementById('buyer-status');

    const genderFilter = document.getElementById('buyer-type');

    const startDate = document.getElementById('buyer-start-date');

    const endDate = document.getElementById('buyer-end-date');

    const filterBtn = document.getElementById('buyer-filter-btn');

    const resetBtn = document.getElementById('buyer-reset-btn');

    const table = document.getElementById('complex-header-datatable');

    const buyerCards = document.querySelectorAll('.buyer-stat-clickable');

    if (!table) return;


    // Get all actual buyer rows
    const rows = Array.from(table.querySelectorAll('tbody tr'))
        .filter(row => row.hasAttribute('data-status'));


    // ======================================
    // Filter Buyers Function
    // ======================================

    function filterBuyers() {

        const search = searchInput.value.trim().toLowerCase();

        const status = statusFilter.value.toLowerCase();

        const gender = genderFilter.value.toLowerCase();

        const fromDate = startDate.value;

        const toDate = endDate.value;


        rows.forEach(function(row) {

            const rowSearch = (row.dataset.search || '').toLowerCase();

            const rowStatus = (row.dataset.status || '').toLowerCase();

            const rowGender = (row.dataset.type || '').toLowerCase();

            const rowDate = row.dataset.date || '';


            const matchesSearch = !search || rowSearch.includes(search);

            const matchesStatus = !status || rowStatus === status;

            const matchesGender = !gender || rowGender === gender;

            const matchesStartDate = !fromDate || (
                rowDate && rowDate >= fromDate
            );

            const matchesEndDate = !toDate || (
                rowDate && rowDate <= toDate
            );


            const isVisible =
                matchesSearch &&
                matchesStatus &&
                matchesGender &&
                matchesStartDate &&
                matchesEndDate;


            row.style.display = isVisible ? '' : 'none';

        });

    }


    // ======================================
    // Highlight Selected Dashboard Card
    // ======================================

    function updateActiveCard(selectedFilter) {

        buyerCards.forEach(function(card) {

            card.classList.remove('active-card');

            if (card.dataset.buyerFilter === selectedFilter) {

                card.classList.add('active-card');

            }

        });

    }


    // ======================================
    // Clickable Dashboard Cards
    // ======================================

    buyerCards.forEach(function(card) {

        function applyCardFilter() {

            const selectedFilter = card.dataset.buyerFilter;


            // Clear other filters
            searchInput.value = '';

            genderFilter.value = '';

            startDate.value = '';

            endDate.value = '';


            // Apply selected status
            if (selectedFilter === 'all') {

                statusFilter.value = '';

            } else {

                statusFilter.value = selectedFilter;

            }


            // Highlight selected card
            updateActiveCard(selectedFilter);


            // Filter table
            filterBuyers();


            // Scroll to buyer table
            table.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });

        }


        // Mouse click
        card.addEventListener('click', applyCardFilter);


        // Keyboard support
        card.addEventListener('keydown', function(event) {

            if (event.key === 'Enter' || event.key === ' ') {

                event.preventDefault();

                applyCardFilter();

            }

        });

    });


    // ======================================
    // Filter Button
    // ======================================

    filterBtn.addEventListener('click', function() {

        filterBuyers();

        // Remove card selection when custom filters are applied
        updateActiveCard('');

    });


    // ======================================
    // Live Search
    // ======================================

    searchInput.addEventListener('input', function() {

        filterBuyers();

        updateActiveCard('');

    });


    // ======================================
    // Status Filter
    // ======================================

    statusFilter.addEventListener('change', function() {

        filterBuyers();

        const selectedStatus = statusFilter.value || 'all';

        updateActiveCard(selectedStatus);

    });


    // ======================================
    // Gender Filter
    // ======================================

    genderFilter.addEventListener('change', function() {

        filterBuyers();

        updateActiveCard('');

    });


    // ======================================
    // Date Filters
    // ======================================

    startDate.addEventListener('change', function() {

        endDate.min = startDate.value || '';

        filterBuyers();

        updateActiveCard('');

    });


    endDate.addEventListener('change', function() {

        startDate.max = endDate.value || '';

        filterBuyers();

        updateActiveCard('');

    });


    // ======================================
    // Reset All Filters
    // ======================================

    resetBtn.addEventListener('click', function() {

        searchInput.value = '';

        statusFilter.value = '';

        genderFilter.value = '';

        startDate.value = '';

        endDate.value = '';

        startDate.removeAttribute('max');

        endDate.removeAttribute('min');


        // Select Total Buyers card
        updateActiveCard('all');


        // Show all buyers
        filterBuyers();

    });


    // Initial state
    updateActiveCard('all');

    filterBuyers();

});

</script>


@include('admin.Include.footer')
