
@include('admin.Include.header')

<div class="page-content subscription-page">
    <div class="page-container p-3">

        {{-- Page Heading --}}
        <div class="subscription-heading">
            <div>
                <h1 class="mb-1 dashboard_title">Subscription Plans</h1>
                <p>Manage your subscription plans and their details.</p>
            </div>

            <a href="{{ route('admin.subscription.create') }}" class="btn theme-btn">
                <i class="fa-solid fa-plus"></i> Add Plan
            </a>
        </div>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="alert alert-success subscription-alert">
                <i class="fa-solid fa-circle-check me-2"></i>
                {{ session('success') }}
            </div>
        @endif

        {{-- Summary Cards --}}
        @php
            $subscriptionPlans = collect($plans);

            $activePlans = $subscriptionPlans->filter(function ($plan) {
                return strtolower((string) $plan->status) === 'active';
            })->count();

            $inactivePlans = $subscriptionPlans->filter(function ($plan) {
                return strtolower((string) $plan->status) !== 'active';
            })->count();
        @endphp

        <div class="row g-3 mb-4">

            {{-- Total Plans --}}
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="subscription-stat bg-danger bg-opacity-10 subscription-filter-card"
                     data-plan-filter="all"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="subscription-stat-icon total bg-danger bg-opacity-10">
                        <i class="fa-solid fa-layer-group text-danger"></i>
                    </div>

                    <div>
                        <p>Total Plans</p>
                        <h4>{{ $subscriptionPlans->count() }}</h4>
                    </div>
                </div>
            </div>

            {{-- Active Plans --}}
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="subscription-stat bg-warning bg-opacity-10 subscription-filter-card"
                     data-plan-filter="active"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="subscription-stat-icon active bg-warning bg-opacity-10">
                        <i class="fa-solid fa-circle-check text-warning"></i>
                    </div>

                    <div>
                        <p>Active Plans</p>
                        <h4>{{ $activePlans }}</h4>
                    </div>
                </div>
            </div>

            {{-- Inactive Plans --}}
            <div class="col-12 col-sm-6 col-xl-4">
                <div class="subscription-stat bg-success bg-opacity-10 subscription-filter-card"
                     data-plan-filter="inactive"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="subscription-stat-icon inactive bg-success bg-opacity-10">
                        <i class="fa-solid fa-circle-pause text-success"></i>
                    </div>

                    <div>
                        <p>Inactive Plans</p>
                        <h4>{{ $inactivePlans }}</h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- Search --}}
        <div class="subscription-table-header card mb-3 p-3">
            <div class="row align-items-center g-2">
                <div class="col-12 col-md-5">
                    <input
                        type="search"
                        class="form-control"
                        id="subscription-search"
                        placeholder="Search subscription plans...">
                </div>

                <div class="col-12 col-md-3">
                    <select class="form-select" id="subscription-status-filter">
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="draft">Draft</option>
                    </select>
                </div>

                <div class="col-12 col-md-3">
                    <select class="form-select" id="subscription-billing-filter">
                        <option value="">All Billing Types</option>
                        <option value="monthly">Monthly</option>
                        <option value="yearly">Yearly</option>
                        <option value="one-time">One-Time</option>
                    </select>
                </div>

                <div class="col-12 col-md-1">
                    <button type="button"
                            class="btn btn-outline-secondary w-100"
                            id="subscription-reset-filter"
                            title="Reset filters">
                        <i class="fa-solid fa-rotate-left"></i>
                    </button>
                </div>
            </div>
        </div>

        {{-- Plans Table --}}
        <div class="subscription-table-card">

            <div class="table-responsive">
                <table class="table subscription-table align-middle mb-0"
                       id="subscription-plans-table">

                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Plan Details</th>
                            <th>Price</th>
                            <th>Duration</th>
                            <th>Features</th>
                            <th>Commission</th>
                            <th>Status</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($plans as $plan)

                            @php
                                $planStatus = strtolower((string) $plan->status);

                                $planDuration = strtolower((string) $plan->duration);

                                $billingType = str_contains($planDuration, 'year')
                                    ? 'yearly'
                                    : (str_contains($planDuration, 'month')
                                        ? 'monthly'
                                        : 'one-time');

                                $statusClass = $planStatus === 'active'
                                    ? 'status-active'
                                    : ($planStatus === 'inactive'
                                        ? 'status-inactive'
                                        : 'status-other');

                                $features = is_array($plan->features)
                                    ? $plan->features
                                    : (is_string($plan->features)
                                        ? (json_decode($plan->features, true) ?: [])
                                        : []);

                                $searchFeatures = implode(' ', array_filter($features));
                            @endphp

                            <tr
                                data-status="{{ $planStatus }}"
                                data-type="{{ $billingType }}">

                                <td>
                                    <span class="subscription-id">
                                        #{{ $plan->id }}
                                    </span>
                                </td>

                                <td>
                                    <div class="plan-name">
                                        <span class="plan-name-icon">
                                            <i class="fa-solid fa-cube"></i>
                                        </span>
                                        <span>{{ $plan->name }}</span>
                                    </div>
                                </td>

                                <td>
                                    <div class="plan-price">
                                        ${{ number_format((float) $plan->price, 2) }}
                                    </div>
                                </td>

                                <td>
                                    <span class="plan-duration">
                                        {{ ucfirst($plan->duration) }}
                                    </span>
                                </td>

                                <td>
                                    @if(count($features))
                                        <ul class="plan-features">
                                            @foreach(array_slice($features, 0, 3) as $feature)
                                                <li>
                                                    <i class="fa-solid fa-check"></i>
                                                    {{ $feature }}
                                                </li>
                                            @endforeach
                                        </ul>

                                        @if(count($features) > 3)
                                            <span class="more-features">
                                                +{{ count($features) - 3 }} more
                                            </span>
                                        @endif
                                    @else
                                        <span class="text-muted">No features listed</span>
                                    @endif
                                </td>

                                <td>
                                    <span class="commission-value">
                                        {{ $plan->commission }}%
                                    </span>
                                </td>

                                <td>
                                    <span class="plan-status {{ $statusClass }}">
                                        <span></span>
                                        {{ ucfirst($plan->status) }}
                                    </span>
                                </td>

                                <td>
                                    <div class="subscription-actions">

                                        <a href="{{ route('admin.subscription.edit', $plan->id) }}"
                                           class="subscription-action edit"
                                           title="Edit plan"
                                           aria-label="Edit plan">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>

                                        <form action="{{ route('admin.subscription.destroy', $plan->id) }}"
                                              method="POST"
                                              class="mb-0"
                                              onsubmit="return confirm('Delete this plan?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="subscription-action delete"
                                                    title="Delete plan"
                                                    aria-label="Delete plan">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>

                                        </form>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="8">
                                    <div class="subscription-empty">
                                        <i class="fa-solid fa-layer-group"></i>
                                        <h5>No subscription plans yet</h5>
                                        <p>Create your first plan to get started.</p>

                                        <a href="{{ route('admin.subscription.create') }}"
                                           class="btn subscription-add-btn">
                                            <i class="fa-solid fa-plus me-2"></i> Add Plan
                                        </a>
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                        {{-- No matching results --}}
                        <tr id="subscription-no-results" style="display:none;">
                            <td colspan="8">
                                <div class="subscription-empty">
                                    <i class="fa-solid fa-magnifying-glass"></i>
                                    <h5>No matching plans found</h5>
                                    <p>Try changing your search or filters.</p>
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>
            </div>

        </div>

    </div>
</div>

@include('admin.Include.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const table = document.getElementById('subscription-plans-table');

    if (!table) return;

    const cards = document.querySelectorAll('.subscription-filter-card');

    const rows = Array.from(
        table.querySelectorAll('tbody tr[data-status]')
    );

    const searchInput = document.getElementById('subscription-search');
    const statusFilter = document.getElementById('subscription-status-filter');
    const billingFilter = document.getElementById('subscription-billing-filter');
    const resetButton = document.getElementById('subscription-reset-filter');
    const noResults = document.getElementById('subscription-no-results');

    let activeCardFilter = 'all';

    function applyFilters() {

        const search = searchInput.value.trim().toLowerCase();
        const selectedStatus = statusFilter.value.toLowerCase();
        const selectedBilling = billingFilter.value.toLowerCase();

        let visibleCount = 0;

        rows.forEach(function (row) {

            const status = (row.dataset.status || '').toLowerCase();
            const type = (row.dataset.type || '').toLowerCase();
            const rowText = row.textContent.toLowerCase();

            let show = true;

            // Summary card filter
            if (activeCardFilter === 'active') {
                show = status === 'active';
            }

            if (activeCardFilter === 'inactive') {
                show = status !== 'active';
            }

            // Search filter
            if (search && !rowText.includes(search)) {
                show = false;
            }

            // Status filter
            if (selectedStatus && status !== selectedStatus) {
                show = false;
            }

            // Billing filter
            if (selectedBilling && type !== selectedBilling) {
                show = false;
            }

            row.style.display = show ? '' : 'none';

            if (show) {
                visibleCount++;
            }

        });

        if (noResults) {
            noResults.style.display = visibleCount === 0 ? '' : 'none';
        }
    }

    // Summary card click
    cards.forEach(function (card) {

        function activateCard() {

            activeCardFilter = card.dataset.planFilter;

            // Clear other filters
            searchInput.value = '';
            statusFilter.value = '';
            billingFilter.value = '';

            applyFilters();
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
        applyFilters();
    });

    // Status filter
    statusFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyFilters();
    });

    // Billing filter
    billingFilter.addEventListener('change', function () {
        activeCardFilter = 'all';
        applyFilters();
    });

    // Reset all filters
    resetButton.addEventListener('click', function () {

        activeCardFilter = 'all';

        searchInput.value = '';
        statusFilter.value = '';
        billingFilter.value = '';

        applyFilters();
    });

    // Initial filtering
    applyFilters();

});
</script>
