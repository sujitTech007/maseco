@include('seller.Include.header')



<div class="wrapper active">
    <div class="page-content">
        <div class="page-container">
            <div class="container">

                @php
                    $initials = collect(explode(' ', trim($user->name ?? 'SU')))
                        ->filter()
                        ->take(2)
                        ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                        ->implode('');

                    $categories = $user->categories ?? collect();

                    $kycStatus = $user->kyc_status
                        ?? $user->verification_status
                        ?? 'Pending';

                    $location = collect([
                        $user->address ?? '',
                        $user->state ?? '',
                        $user->country ?? ''
                    ])->filter()->implode(', ');

                    $offerings = $user->products_offerings
                        ?? $user->products_offered
                        ?? null;
                @endphp

                <div class="myaccountPage p-0 bg-transparent">

                    {{-- Profile Header --}}
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">

                        <div class="bg-success bg-gradient position-relative"
                             style="min-height:80px; opacity:.85;">
                        </div>

                        <div class="px-4 pb-3">

                            <div class="d-flex flex-wrap align-items-center gap-3">

                                {{-- Profile Avatar --}}
                                <div class="rounded-4 border border-4 border-white shadow-sm
                                            d-flex align-items-center justify-content-center
                                            fw-bold text-success flex-shrink-0"
                                     style="width:94px;height:94px;background:#c5e9dc;
                                            font-size:30px;margin-top:-30px;    z-index: 9;">

                                    {{ $initials ?: 'SU' }}

                                </div>

                                {{-- Profile Information --}}
                                <div class="flex-grow-1 d-flex justify-content-between">

                                    <div class="flex-grow-1">
                                        <h4 class="fw-bold mb-1">
                                        {{ $user->name ?? 'User Name' }}
                                    </h4>

                                    <div class="d-flex flex-wrap align-items-center gap-3 small text-muted">

                                        <span>
                                            <i class="fa-regular fa-building me-1"></i>
                                            {{ $user->company_name ?? 'Company Name' }}
                                        </span>

                                        <span>
                                            <i class="fa-solid fa-location-dot me-1"></i>
                                            {{ $user->state ?? '' }}
                                            {{ $user->country ? ', '.$user->country : '' }}
                                        </span>

                                        <span class="badge rounded-pill bg-light text-primary">
                                            {{ $user->business_type ?? 'Supplier' }}
                                        </span>

                                        <span class="badge rounded-pill bg-success-subtle text-success">
                                            <i class="fa-solid fa-check-circle me-1"></i>
                                            {{ $kycStatus }}
                                        </span>

                                    </div>
                                    </div>


                                     <a href="{{ route('seller.profile.edit') }}"
                                        class="btn btn-success rounded-3 px-3">
                                            <i class="fa-solid fa-pen-to-square me-1"></i>
                                            Edit Profile
                                        </a>
                

                                </div>

                                

                                {{-- Edit Profile --}}
                                {{-- Add your actual edit route here if available --}}

                            </div>

                        </div>

                        {{-- Profile Summary --}}
                        <div class="border-top">

                            <div class="row g-0">

                                <div class="col-6 col-md-3 p-3 border-end">

                                    <small class="text-muted text-uppercase">
                                        Account Type
                                    </small>

                                    <div class="fw-bold">
                                        {{ $user->business_type ?? 'Supplier' }}
                                    </div>

                                </div>

                                <div class="col-6 col-md-3 p-3 border-end">

                                    <small class="text-muted text-uppercase">
                                        GST Number
                                    </small>

                                    <div class="fw-bold">
                                        {{ $user->gst ?: 'Not Added' }}
                                    </div>

                                </div>

                                <div class="col-6 col-md-3 p-3 border-end">

                                    <small class="text-muted text-uppercase">
                                        Categories
                                    </small>

                                    <div class="fw-bold">
                                        {{ $categories->count() }} Selected
                                    </div>

                                </div>

                                <div class="col-6 col-md-3 p-3">

                                    <small class="text-muted text-uppercase">
                                        Verification
                                    </small>

                                    <div class="fw-bold text-success">
                                        {{ $kycStatus }}
                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- Profile Content --}}
                    <div class="row g-4">

                        {{-- LEFT COLUMN --}}
                        <div class="col-lg-5">

                            {{-- Contact Information --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                                <div class="card-header bg-white border-bottom p-2">

                                    <h5 class="fw-bold mb-0">
                                        <span class="bg-success-subtle text-success rounded-3
                                                     p-2 me-2 d-inline-flex align-items-center">
                                            <i class="fa-regular fa-user"></i>
                                        </span>
                                        Contact Information
                                    </h5>

                                </div>

                                <div class="card-body p-3 pt-0">

                                    {{-- Full Name --}}
                                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">

                                        <div class="bg-light rounded-3 p-2 text-muted">
                                            <i class="fa-regular fa-user fa-lg"></i>
                                        </div>

                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block">Full name</small>
                                            <div class="fw-bold">
                                                {{ $user->name ?? 'Not Added' }}
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Email --}}
                                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">

                                        <div class="bg-light rounded-3 p-2 text-muted">
                                            <i class="fa-regular fa-envelope fa-lg"></i>
                                        </div>

                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block">Email address</small>
                                            <div class="fw-bold text-break">
                                                {{ $user->email ?? 'Not Added' }}
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Phone --}}
                                    <div class="d-flex align-items-center gap-3 py-2 border-bottom">

                                        <div class="bg-light rounded-3 p-2 text-muted">
                                            <i class="fa-solid fa-phone fa-lg"></i>
                                        </div>

                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block">Phone number</small>
                                            <div class="fw-bold">
                                                {{ $user->country_code ?? '' }}
                                                {{ $user->phone ?? 'Not Added' }}
                                            </div>
                                        </div>

                                    </div>

                                    {{-- Password --}}
                                    <div class="d-flex align-items-center gap-3 py-2">

                                        <div class="bg-light rounded-3 p-2 text-muted">
                                            <i class="fa-solid fa-lock fa-lg"></i>
                                        </div>

                                        <div class="flex-grow-1">
                                            <small class="text-muted d-block">Password</small>
                                            <div class="fw-bold">
                                                <span class="text-muted">••••••••••</span>
                                                <small class="text-muted fw-normal ms-1">
                                                    Protected
                                                </small>
                                            </div>
                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Business Location --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                                <div class="card-header bg-white border-bottom p-2">

                                    <h5 class="fw-bold mb-0">
                                        <span class="bg-success-subtle text-success rounded-3
                                                     p-2 me-2 d-inline-flex align-items-center">
                                            <i class="fa-solid fa-location-dot"></i>
                                        </span>
                                        Business Location
                                    </h5>

                                </div>

                                <div class="card-body p-3">

                                    {{-- Location Preview --}}
                                    <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($location ?: 'Business Location') }}"
                                       target="_blank"
                                       rel="noopener noreferrer"
                                       class="text-decoration-none">

                                        <div class="rounded-3 bg-info-subtle border
                                                    d-flex flex-column align-items-center
                                                    justify-content-center text-center p-4 mb-3"
                                             style="min-height:150px;">

                                            <i class="fa-solid fa-location-dot
                                                      text-success fa-3x mb-3"></i>

                                            <span class="badge bg-white text-dark rounded-3 p-2">
                                                <i class="fa-solid fa-map-pin text-success me-1"></i>
                                                {{ $user->state ?? '' }}
                                                {{ $user->country ? ', '.$user->country : '' }}
                                            </span>

                                            <small class="text-muted mt-2">
                                                View on Google Maps
                                            </small>

                                        </div>

                                    </a>

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <small class="text-muted d-block">
                                                Country
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->country ?? 'Not Added' }}
                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <small class="text-muted d-block">
                                                State / Province
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->state ?? 'Not Added' }}
                                            </div>

                                        </div>

                                        <div class="col-12">

                                            <small class="text-muted d-block">
                                                Business address
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->address ?? 'Not Added' }}
                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- RIGHT COLUMN --}}
                        <div class="col-lg-7">

                            {{-- Business Details --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                                <div class="card-header bg-white border-bottom p-2">

                                    <h5 class="fw-bold mb-0">
                                        <span class="bg-success-subtle text-success rounded-3
                                                     p-2 me-2 d-inline-flex align-items-center">
                                            <i class="fa-regular fa-building"></i>
                                        </span>
                                        Business Details
                                    </h5>

                                </div>

                                <div class="card-body p-3">

                                    <div class="row g-3">

                                        <div class="col-md-6">

                                            <small class="text-muted d-block mb-1">
                                                Business / Company name
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->company_name ?? 'Not Added' }}
                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <small class="text-muted d-block mb-1">
                                                Business type
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->business_type ?? 'Not Selected' }}
                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <small class="text-muted d-block mb-1">
                                                GST number
                                            </small>

                                            <div class="fw-bold">
                                                {{ $user->gst ?? 'Not Added' }}
                                            </div>

                                        </div>

                                        <div class="col-md-6">

                                            <small class="text-muted d-block mb-1">
                                                KYC status
                                            </small>

                                            <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                                {{ $kycStatus }}
                                            </span>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Products & Categories --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                                <div class="card-header bg-white border-bottom p-2">

                                    <h5 class="fw-bold mb-0">
                                        <span class="bg-success-subtle text-success rounded-3
                                                     p-2 me-2 d-inline-flex align-items-center">
                                            <i class="fa-solid fa-tags"></i>
                                        </span>
                                        Products & Categories
                                    </h5>

                                </div>

                                <div class="card-body p-3">

                                    {{-- Product Categories --}}
                                    <div class="mb-4">

                                        <small class="text-muted fw-bold text-uppercase">
                                            Product Categories
                                        </small>

                                        <div class="d-flex flex-wrap gap-2 mt-2">

                                            @forelse($categories as $category)

                                                <span class="badge bg-success-subtle text-success
                                                             border rounded-pill px-3 py-2">
                                                    {{ $category->name ?? $category->category_name ?? 'Category' }}
                                                </span>

                                            @empty

                                                <span class="text-muted small">
                                                    No categories selected
                                                </span>

                                            @endforelse

                                        </div>

                                    </div>


                                    {{-- Subcategories --}}
                                    <div class="mb-4">

                                        <small class="text-muted fw-bold text-uppercase">
                                            Subcategories
                                        </small>

                                        <div class="mt-2">

                                            @forelse($categories as $category)

                                                @if(isset($category->subcategories) && $category->subcategories->count())

                                                    <div class="fw-semibold mb-2">
                                                        {{ $category->name ?? $category->category_name }}
                                                    </div>

                                                    <div class="d-flex flex-wrap gap-2 mb-3">

                                                        @foreach($category->subcategories as $subcategory)

                                                            <span class="badge bg-light text-dark border rounded-pill px-3 py-2">
                                                                {{ $subcategory->name ?? $subcategory->subcategory_name ?? '' }}
                                                            </span>

                                                        @endforeach

                                                    </div>

                                                @endif

                                            @empty

                                                <span class="text-muted small">
                                                    No subcategories available
                                                </span>

                                            @endforelse

                                        </div>

                                    </div>


                                    {{-- Products & Offerings --}}
                                    <div>

                                        <small class="text-muted fw-bold text-uppercase">
                                            Products & Offerings
                                        </small>

                                        <div class="bg-light border rounded-3 p-3 mt-2">

                                            <p class="mb-0 text-muted">
                                                {{ $offerings ?: 'No product details added yet.' }}
                                            </p>

                                        </div>

                                    </div>

                                </div>

                            </div>


                            {{-- Business Verification --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">

                                <div class="card-body p-3">

                                    <div class="d-flex flex-wrap align-items-center gap-3">

                                        <div class="bg-success-subtle text-success rounded-3 p-2">
                                            <i class="fa-solid fa-shield-halved fa-lg"></i>
                                        </div>

                                        <div class="flex-grow-1">

                                            <h6 class="fw-bold mb-1">
                                                Business verification (KYC)
                                            </h6>

                                            <small class="text-muted">
                                                Your business verification status:
                                                <span class="text-success fw-semibold">
                                                    {{ $kycStatus }}
                                                </span>
                                            </small>

                                        </div>

                                        <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2">
                                            <i class="fa-solid fa-check-circle me-1"></i>
                                            {{ $kycStatus }}
                                        </span>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

@include('seller.Include.footer')

