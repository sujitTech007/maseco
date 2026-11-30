
@include('admin.Include.header')

<div class="page-content">
    <div class="page-container p-3">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h1 class="mb-1 dashboard_title">Order Tracking</h1>
                <p class="text-muted mb-0">Review shipment progress and delivery details for customer orders.</p>
            </div>

            <a href="{{ route('admin.orders') }}" class="btn theme-btn">
                <i class="fa-solid fa-box"></i> All Orders
            </a>
        </div>

        <!-- Summary Cards -->
        <div class="row g-2 mb-3">

            <!-- Total Orders -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 tracking-summary-card"
                     data-tracking-filter="all"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small mb-1">Total Orders</div>
                                <h4 class="mb-0 fw-bold fs-1">{{ $totalOrders }}</h4>
                            </div>

                            <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="fas fa-shopping-cart fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- In Delivery -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 tracking-summary-card"
                     data-tracking-filter="in_delivery"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small mb-1">In Delivery</div>
                                <h4 class="mb-0 fw-bold text-primary fs-1">{{ $inTransitOrders }}</h4>
                            </div>

                            <div class="bg-info bg-opacity-10 text-info rounded-3 p-2">
                                <i class="fas fa-truck fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Delivered -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 tracking-summary-card"
                     data-tracking-filter="delivered"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small mb-1">Delivered</div>
                                <h4 class="mb-0 fw-bold text-success fs-1">{{ $deliveredOrders }}</h4>
                            </div>

                            <div class="bg-success bg-opacity-10 text-success rounded-3 p-2">
                                <i class="fas fa-check-circle fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tracking Pending -->
            <div class="col-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100 tracking-summary-card"
                     data-tracking-filter="tracking_pending"
                     role="button"
                     tabindex="0"
                     style="cursor:pointer;">

                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <div class="text-muted small mb-1">Tracking Pending</div>
                                <h4 class="mb-0 fw-bold text-warning fs-1">{{ $untrackedOrders }}</h4>
                            </div>

                            <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                                <i class="fas fa-map-marker-alt fs-5"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Search and Filters -->
        <div class="card border-0 shadow-sm">

            <div class="card-body border-bottom">

                <form method="GET"
                      action="{{ route('admin.tracking') }}"
                      class="row g-2 align-items-end"
                      id="tracking-filter-form">

                    <div class="col-12 col-md-7">
                        <label for="tracking-search" class="form-label">Search</label>

                        <input
                            id="tracking-search"
                            name="search"
                            type="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Order UID, tracking number, buyer name or email">
                    </div>

                    <div class="col-12 col-md-3">
                        <label for="tracking-status" class="form-label">Order status</label>

                        <select id="tracking-status" name="status" class="form-select">
                            <option value="">All statuses</option>

                            @foreach(['pending', 'confirmed', 'processing', 'shipped', 'in_transit', 'out_for_delivery', 'delivered', 'cancelled'] as $statusOption)
                                <option value="{{ $statusOption }}"
                                    @selected(request('status') === $statusOption)>
                                    {{ ucwords(str_replace('_', ' ', $statusOption)) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-6 col-md-1 d-grid">
                        <button class="btn theme-btn" type="submit" style="height:38px;">
                            Filter
                        </button>
                    </div>

                    <div class="col-6 col-md-1 d-grid">
                        <a class="btn btn-light border" href="{{ route('admin.tracking') }}">
                            Reset
                        </a>
                    </div>

                </form>

            </div>

            <!-- Orders Table -->
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0" id="tracking-orders-table">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">Order ID</th>
                            <th>Order UID</th>
                            <th>Buyer</th>
                            <th>Item</th>
                            <th>Status</th>
                            <th>Tracking number</th>
                            <th>Carrier / method</th>
                            <th>Estimated delivery</th>
                            <th>Updated</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($orders as $order)

                            @php
                                $status = strtolower((string) ($order->status ?? 'pending'));

                                $hasTracking = filled($order->tracking_number ?? null);

                                $badgeClass = match ($status) {
                                    'delivered', 'completed' => 'bg-success',
                                    'shipped', 'in_transit', 'out_for_delivery' => 'bg-primary',
                                    'cancelled', 'canceled', 'failed' => 'bg-danger',
                                    'pending' => 'bg-warning text-dark',
                                    default => 'bg-secondary',
                                };
                            @endphp

                            <tr
                                data-order-status="{{ $status }}"
                                data-has-tracking="{{ $hasTracking ? '1' : '0' }}">

                                <td class="ps-3">#{{ $order->id }}</td>

                                <td class="fw-semibold">
                                    {{ $order->uid ?? ('ORD' . str_pad((string) $order->id, 4, '0', STR_PAD_LEFT)) }}
                                </td>

                                <td>
                                    {{ $order->user?->name ?? 'Guest / unavailable' }}
                                    <div class="small text-muted">
                                        {{ $order->user?->email ?? '' }}
                                    </div>
                                </td>

                                <td>
                                    {{ $order->material?->name ?? 'Marketplace order' }}
                                </td>

                                <td>
                                    <span class="badge {{ $badgeClass }}">
                                        {{ ucwords(str_replace('_', ' ', $status)) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $hasTracking ? $order->tracking_number : 'Not assigned' }}
                                </td>

                                <td>
                                    {{ $order->shipping_method ?: 'Not updated' }}
                                </td>

                                <td>
                                    {{ $order->estimated_delivery
                                        ? \Illuminate\Support\Carbon::parse($order->estimated_delivery)->format('d M Y')
                                        : 'Not available' }}
                                </td>

                                <td>
                                    {{ $order->updated_at?->format('d M Y') ?? '—' }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fa-solid fa-truck-fast fs-2 text-muted mb-3"></i>
                                    <div class="fw-semibold">No orders found</div>
                                    <div class="text-muted small">
                                        Try changing your search or status filter.
                                    </div>
                                </td>
                            </tr>

                        @endforelse

                        <!-- No matching results -->
                        <tr id="tracking-no-results" style="display:none;">
                            <td colspan="9" class="text-center py-5">
                                <i class="fa-solid fa-inbox fs-2 text-muted mb-3"></i>
                                <div class="fw-semibold">No matching orders found</div>
                                <div class="text-muted small">
                                    Try selecting another summary card.
                                </div>
                            </td>
                        </tr>

                    </tbody>

                </table>

            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="card-footer bg-white" id="tracking-pagination">
                    {{ $orders->links() }}
                </div>
            @endif

        </div>

    </div>
</div>

@include('admin.Include.footer')

<script>
document.addEventListener('DOMContentLoaded', function () {

    const table = document.getElementById('tracking-orders-table');

    if (!table) return;

    const cards = document.querySelectorAll('[data-tracking-filter]');

    const rows = Array.from(
        table.querySelectorAll('tbody tr[data-order-status]')
    );

    const noResults = document.getElementById('tracking-no-results');

    const form = document.getElementById('tracking-filter-form');
    const searchInput = document.getElementById('tracking-search');
    const statusSelect = document.getElementById('tracking-status');

    let activeFilter = 'all';

    function applyTrackingFilter() {

        let visibleCount = 0;

        rows.forEach(function (row) {

            const status = (row.dataset.orderStatus || '').toLowerCase();
            const hasTracking = row.dataset.hasTracking === '1';

            let show = true;

            // Total Orders
            if (activeFilter === 'all') {
                show = true;
            }

            // In Delivery
            else if (activeFilter === 'in_delivery') {
                show = ['shipped', 'in_transit', 'out_for_delivery'].includes(status);
            }

            // Delivered
            else if (activeFilter === 'delivered') {
                show = ['delivered', 'completed'].includes(status);
            }

            // Tracking Pending
            else if (activeFilter === 'tracking_pending') {
                show = !hasTracking;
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

            activeFilter = card.dataset.trackingFilter;

            // Clear other filters
            searchInput.value = '';
            statusSelect.value = '';

            // Apply card filter
            applyTrackingFilter();

        }

        card.addEventListener('click', activateCard);

        card.addEventListener('keydown', function (event) {

            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                activateCard();
            }

        });

    });

    // When normal filters are submitted, use server-side filtering
    form.addEventListener('submit', function () {
        activeFilter = 'all';
    });

});
</script>
