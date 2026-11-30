
@include('admin.Include.header')

<style>
    /* Clickable Manufacturer Summary Cards */
    .summary-card {
        cursor: pointer;
        transition: all 0.25s ease;
        user-select: none;
    }

    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.10);
    }

    .summary-card:focus-visible {
        outline: 2px solid #198754;
        outline-offset: 3px;
    }

    .summary-card.active-card {
        outline: 2px solid #198754;
        outline-offset: 2px;
    }
</style>

<div class="page-content manufacturer-page">

    <div class="page-container">
        <div class="container">

            <!-- Page Heading -->
            <div class="mb-3">
                <h1 class="mb-1 dashboard_title">Manufacturer Directory</h1>
                <p class="text-muted mb-0">
                    View manufacturer details and manage account status.
                </p>
            </div>

            @php
                $manufacturerTotal = $manufacturers->count();
                $manufacturerActive = $manufacturers->where('status', '1')->count();
                $manufacturerInactive = $manufacturerTotal - $manufacturerActive;

                $kycMap = $kycMap ?? collect();
            @endphp


            <!-- ====================================== -->
            <!-- Manufacturer Summary Cards -->
            <!-- ====================================== -->

            <div class="manufacturer-summary">

                <!-- Total Manufacturers -->
                <div class="summary-card bg-danger bg-opacity-10 active-card"
                    data-manufacturer-filter="all"
                    role="button"
                    tabindex="0"
                    title="View all manufacturers"
                    aria-label="View all manufacturers">

                    <div class="summary-icon bg-danger bg-opacity-10">
                        <i class="fa-solid fa-building text-danger"></i>
                    </div>

                    <div>
                        <p class="summary-label">Total Manufacturers</p>
                        <h4 class="summary-number">{{ $manufacturerTotal }}</h4>
                    </div>

                </div>


                <!-- Active Manufacturers -->
                <div class="summary-card bg-warning bg-opacity-10"
                    data-manufacturer-filter="active"
                    role="button"
                    tabindex="0"
                    title="View active manufacturers"
                    aria-label="View active manufacturers">

                    <div class="summary-icon bg-warning bg-opacity-10">
                        <i class="fa-solid fa-circle-check text-warning"></i>
                    </div>

                    <div>
                        <p class="summary-label">Active Manufacturers</p>
                        <h4 class="summary-number">{{ $manufacturerActive }}</h4>
                    </div>

                </div>


                <!-- Inactive Manufacturers -->
                <div class="summary-card bg-success bg-opacity-10"
                    data-manufacturer-filter="inactive"
                    role="button"
                    tabindex="0"
                    title="View inactive manufacturers"
                    aria-label="View inactive manufacturers">

                    <div class="summary-icon bg-success bg-opacity-10">
                        <i class="fa-solid fa-user-slash text-success"></i>
                    </div>

                    <div>
                        <p class="summary-label">Inactive Manufacturers</p>
                        <h4 class="summary-number">{{ $manufacturerInactive }}</h4>
                    </div>

                </div>

            </div>


            <!-- ====================================== -->
            <!-- Manufacturer Filters -->
            <!-- ====================================== -->

            <div class="card mb-4">

                <div class="card-body">

                    <div class="row g-3 align-items-end card_filters_form">

                        <!-- Search -->
                        <div class="col-md-3">

                            <label class="form-label" for="manufacturer-search">
                                Search Manufacturer
                            </label>

                            <div class="input-group">

                                <span class="input-group-text">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                </span>

                                <input
                                    type="search"
                                    class="form-control"
                                    id="manufacturer-search"
                                    placeholder="Name, email, mobile, company...">

                            </div>

                        </div>


                        <!-- Status -->
                        <div class="col">

                            <label class="form-label" for="manufacturer-status">
                                Status
                            </label>

                            <select class="form-select" id="manufacturer-status">

                                <option value="">All Status</option>
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>

                            </select>

                        </div>


                        <!-- Manufacturer Type -->
                        <div class="col">

                            <label class="form-label" for="manufacturer-type">
                                Manufacturer Type
                            </label>

                            <select class="form-select" id="manufacturer-type">

                                <option value="">All Types</option>
                                <option value="textile">Textile Manufacturer</option>
                                <option value="garment">Garment Manufacturer</option>
                                <option value="fabric">Fabric Manufacturer</option>
                                <option value="recycled">Recycled Textile Manufacturer</option>

                            </select>

                        </div>


                        <!-- Start Date -->
                        <div class="col">

                            <label class="form-label" for="manufacturer-start-date">
                                Start Date
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="manufacturer-start-date">

                        </div>


                        <!-- End Date -->
                        <div class="col">

                            <label class="form-label" for="manufacturer-end-date">
                                End Date
                            </label>

                            <input
                                type="date"
                                class="form-control"
                                id="manufacturer-end-date">

                        </div>


                        <!-- Filter Buttons -->
                        <div class="col-auto d-flex align-items-end gap-1">

                            <label class="form-label d-none d-xl-block">&nbsp;</label>

                            <div class="d-flex gap-1">

                                <button
                                    type="button"
                                    class="btn btn-success flex-fill"
                                    id="manufacturer-filter-btn"
                                    title="Apply Filter">

                                    <i class="fa-solid fa-filter"></i>

                                </button>


                                <button
                                    type="button"
                                    class="btn btn-outline-secondary flex-fill"
                                    id="manufacturer-reset-btn"
                                    title="Reset Filter">

                                    <i class="fa-solid fa-rotate-left"></i>

                                </button>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <!-- ====================================== -->
            <!-- Manufacturer Table -->
            <!-- ====================================== -->

            <div class="manufacturer-table-card">

                <div class="table-responsive">

                    <table
                        class="table manufacturer-table table-hover mb-0"
                        id="manufacturer-directory-table"
                        style="width:100%;">

                        <thead>
                            <tr>
                                <th>S No.</th>
                                <th>Name</th>
                                <th>Email</th>
                                <th>Mobile No.</th>
                                <th>Company Name</th>
                                <th>KYC</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>


                        <tbody>

                            @forelse($manufacturers as $manufacturer)

                                @php
                                    $mfrKyc = $kycMap->get($manufacturer->id);

                                    $kycStatus = $mfrKyc->status ?? 'not_submitted';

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
                                    data-status="{{ $manufacturer->status == '1' ? 'active' : 'inactive' }}"
                                    data-type="{{ strtolower(trim((string) ($manufacturer->business_type ?? ''))) }}"
                                    data-date="{{ $manufacturer->created_at?->format('Y-m-d') }}"
                                    data-search="{{ strtolower($manufacturer->name . ' ' . $manufacturer->email . ' ' . ($manufacturer->phone ?? '') . ' ' . ($manufacturer->country_code ?? '') . ' ' . ($manufacturer->company_name ?? '')) }}">


                                    <!-- Serial Number -->
                                    <td>
                                        {{ $loop->iteration }}
                                    </td>


                                    <!-- Name -->
                                    <td>
                                        <h5 class="manufacturer-name">
                                            {{ $manufacturer->name }}
                                        </h5>
                                    </td>


                                    <!-- Email -->
                                    <td>
                                        <span class="manufacturer-email">
                                            {{ $manufacturer->email }}
                                        </span>
                                    </td>


                                    <!-- Mobile -->
                                    <td>
                                        {{ trim(($manufacturer->country_code ?? '') . ' ' . ($manufacturer->phone ?? '')) }}
                                    </td>


                                    <!-- Company -->
                                    <td>
                                        <span class="manufacturer-company">
                                            {{ $manufacturer->company_name }}
                                        </span>
                                    </td>


                                    <!-- KYC -->
                                    <td>
                                        <span class="badge bg-{{ $kycBadge }} p-1">
                                            {{ $kycText }}
                                        </span>
                                    </td>


                                    <!-- Status -->
                                    <td>

                                        <div class="manufacturer-status">

                                            <div class="form-check form-switch form-check-status-toggle">

                                                <input
                                                    class="form-check-input manufacturer-status-toggle"
                                                    type="checkbox"
                                                    data-id="{{ $manufacturer->id }}"
                                                    aria-label="Toggle status for {{ $manufacturer->name }}"
                                                    {{ $manufacturer->status == '1' ? 'checked' : '' }}>

                                            </div>

                                        </div>

                                    </td>


                                    <!-- Actions -->
                                    <td>

                                        <div class="actionBtn d-flex align-items-center justify-content gap-1 td_actions_btns position-relative">

                                            <!-- View Manufacturer -->
                                            <a
                                                href="{{ route('admin.manufacturer.show', $manufacturer->id) }}"
                                                class="btn btn-sm btn-outline-primary"
                                                title="View manufacturer"
                                                aria-label="View {{ $manufacturer->name }}">

                                                <i class="fa-solid fa-eye"></i>

                                            </a>


                                            <!-- KYC Status -->
                                            @php
                                                $__kycPending = \App\Models\KycSubmission::where('account_type', 'manufacturer')
                                                    ->where('account_id', $manufacturer->id)
                                                    ->where('status', 'pending')
                                                    ->exists();
                                            @endphp


                                            <!-- Review KYC -->
                                            <a
                                                href="{{ route('admin.kyc.index', ['type' => 'manufacturer']) }}"
                                                class="kyc-row-action btn btn-outline-info"
                                                aria-label="Review manufacturer KYC"
                                                title="Review manufacturer KYC">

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
                                    <td colspan="8" class="manufacturer-empty">
                                        No manufacturers found.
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
<!-- Manufacturer Filters and Clickable Cards -->
<!-- ====================================== -->

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('manufacturer-search');
    const statusFilter = document.getElementById('manufacturer-status');
    const typeFilter = document.getElementById('manufacturer-type');

    const startDate = document.getElementById('manufacturer-start-date');
    const endDate = document.getElementById('manufacturer-end-date');

    const filterBtn = document.getElementById('manufacturer-filter-btn');
    const resetBtn = document.getElementById('manufacturer-reset-btn');

    const table = document.getElementById('manufacturer-directory-table');

    const manufacturerCards = document.querySelectorAll(
        '.summary-card[data-manufacturer-filter]'
    );

    if (!table) return;


    // ======================================
    // DataTables Detection
    // ======================================

    const useDataTable = window.jQuery &&
        $.fn.DataTable &&
        $.fn.DataTable.isDataTable(table);

    const dataTableApi = useDataTable
        ? $(table).DataTable()
        : null;


    // ======================================
    // Table Rows
    // ======================================

    const rows = Array.from(
        table.querySelectorAll('tbody tr')
    ).filter(row => row.hasAttribute('data-status'));


    // ======================================
    // Check Manufacturer Filters
    // ======================================

    function checkManufacturerFilters(row) {

        const search = searchInput.value.trim().toLowerCase();
        const status = statusFilter.value.toLowerCase();
        const type = typeFilter.value.toLowerCase();

        const fromDate = startDate.value;
        const toDate = endDate.value;

        const rowSearch = (row.dataset.search || '').toLowerCase();
        const rowStatus = (row.dataset.status || '').toLowerCase();
        const rowType = (row.dataset.type || '').toLowerCase();
        const rowDate = row.dataset.date || '';


        const matchesSearch =
            !search || rowSearch.includes(search);

        const matchesStatus =
            !status || rowStatus === status;

        const matchesType =
            !type || rowType.includes(type);

        const matchesStartDate =
            !fromDate || (rowDate && rowDate >= fromDate);

        const matchesEndDate =
            !toDate || (rowDate && rowDate <= toDate);


        return (
            matchesSearch &&
            matchesStatus &&
            matchesType &&
            matchesStartDate &&
            matchesEndDate
        );

    }


    // ======================================
    // Filter Manufacturers
    // ======================================

    function filterManufacturers() {

        if (useDataTable) {

            dataTableApi.draw();

        } else {

            rows.forEach(function (row) {

                row.style.display =
                    checkManufacturerFilters(row) ? '' : 'none';

            });

        }

    }


    // ======================================
    // DataTables Custom Filter
    // ======================================

    if (useDataTable) {

        $.fn.dataTable.ext.search.push(function (
            settings,
            data,
            dataIndex
        ) {

            if (settings.nTable !== table) {
                return true;
            }

            const row = settings.aoData[dataIndex].nTr;

            return row ? checkManufacturerFilters(row) : true;

        });

    }


    // ======================================
    // Highlight Selected Card
    // ======================================

    function updateActiveCard(selectedFilter) {

        manufacturerCards.forEach(function (card) {

            card.classList.toggle(
                'active-card',
                card.dataset.manufacturerFilter === selectedFilter
            );

        });

    }


    // ======================================
    // Clickable Summary Cards
    // ======================================

    manufacturerCards.forEach(function (card) {

        function applyCardFilter() {

            const selectedFilter = card.dataset.manufacturerFilter;


            // Clear other filters
            searchInput.value = '';
            typeFilter.value = '';

            startDate.value = '';
            endDate.value = '';

            startDate.removeAttribute('max');
            endDate.removeAttribute('min');


            // Apply selected status
            statusFilter.value =
                selectedFilter === 'all' ? '' : selectedFilter;


            // Highlight selected card
            updateActiveCard(selectedFilter);


            // Apply table filter
            filterManufacturers();


            // Scroll to table
            table.scrollIntoView({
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
    // Apply Filter Button
    // ======================================

    filterBtn.addEventListener('click', function () {

        filterManufacturers();

        updateActiveCard('');

    });


    // ======================================
    // Live Search
    // ======================================

    searchInput.addEventListener('input', function () {

        filterManufacturers();

        updateActiveCard('');

    });


    // ======================================
    // Status Dropdown
    // ======================================

    statusFilter.addEventListener('change', function () {

        filterManufacturers();

        updateActiveCard(statusFilter.value || 'all');

    });


    // ======================================
    // Manufacturer Type Dropdown
    // ======================================

    typeFilter.addEventListener('change', function () {

        filterManufacturers();

        updateActiveCard('');

    });


    // ======================================
    // Start Date Filter
    // ======================================

    startDate.addEventListener('change', function () {

        endDate.min = startDate.value || '';

        if (endDate.value && startDate.value > endDate.value) {
            endDate.value = '';
        }

        filterManufacturers();

        updateActiveCard('');

    });


    // ======================================
    // End Date Filter
    // ======================================

    endDate.addEventListener('change', function () {

        startDate.max = endDate.value || '';

        if (startDate.value && endDate.value < startDate.value) {
            startDate.value = '';
        }

        filterManufacturers();

        updateActiveCard('');

    });


    // ======================================
    // Reset Filters
    // ======================================

    resetBtn.addEventListener('click', function () {

        searchInput.value = '';
        statusFilter.value = '';
        typeFilter.value = '';

        startDate.value = '';
        endDate.value = '';

        startDate.removeAttribute('max');
        endDate.removeAttribute('min');


        // Highlight Total Manufacturers card
        updateActiveCard('all');


        // Show all manufacturers
        filterManufacturers();

    });


    // ======================================
    // Initial State
    // ======================================

    updateActiveCard('all');

    filterManufacturers();


    // ======================================
    // Manufacturer Status Toggle AJAX
    // ======================================

    document.querySelectorAll('.manufacturer-status-toggle').forEach(function (toggle) {

        toggle.addEventListener('change', async function () {

            const checkbox = this;

            const previousStatus = !checkbox.checked;

            const status = checkbox.checked ? 1 : 0;


            try {

                const response = await fetch(
                    '{{ url("admin/manufacturer/status") }}/' +
                    encodeURIComponent(checkbox.dataset.id),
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


                // Update row status
                const row = checkbox.closest('tr');

                if (row) {

                    row.dataset.status = status ? 'active' : 'inactive';

                }


                // Refresh filtered table
                filterManufacturers();


            } catch (error) {

                checkbox.checked = previousStatus;

                window.alert(
                    'Could not update manufacturer status. Please try again.'
                );

            }

        });

    });

});
</script>

@include('admin.Include.footer')
