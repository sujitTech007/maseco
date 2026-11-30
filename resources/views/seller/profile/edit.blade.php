
@include('seller.Include.header')

<div class="wrapper active">
    <div class="page-content">
        <div class="page-container">
            <div class="container">

                <div class="myaccountPage py-2">

                    @php
                        $initials = collect(explode(' ', trim($user->name ?? 'SU')))
                            ->filter()
                            ->take(2)
                            ->map(fn($word) => strtoupper(substr($word, 0, 1)))
                            ->implode('');

                        $savedCountry = old('country', $user->country ?? '');
                        $savedState = old('state', $user->state ?? '');
                    @endphp

                    {{-- Page Heading --}}
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">

                        <div>
                            <h4 class="fw-bold mb-1">Edit Profile</h4>
                            <p class="text-secondary mb-0 small">
                                Manage your personal and business information.
                            </p>
                        </div>

                        <a href="{{ route('seller.profile') }}"
                           class="btn btn-light border rounded-3 px-3">
                            <i class="fa-solid fa-arrow-left me-1"></i>
                            Back to Profile
                        </a>

                    </div>


                   

                    <div class="row g-4">

                        {{-- LEFT COLUMN --}}
                        <div class="col-lg-5">

                            {{-- Contact Information --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-4">

                                <div class="card-header bg-white border-bottom py-3 px-4">

                                    <h5 class="fw-bold mb-0">
                                        <span class="bg-success-subtle text-success rounded-3 p-2 me-2">
                                            <i class="fa-regular fa-user"></i>
                                        </span>
                                        Contact Information
                                    </h5>

                                </div>

                                <div class="card-body p-4">

                                    <form method="POST"
                                          action="{{ route('seller.profile.update') }}">

                                        @csrf

                                        {{-- Full Name --}}
                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                Full Name <span class="text-danger">*</span>
                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text bg-light">
                                                    <i class="fa-regular fa-user"></i>
                                                </span>

                                                <input type="text"
                                                       name="name"
                                                       class="form-control"
                                                       placeholder="Enter full name"
                                                       value="  {{ old('name', $user->name) }}"
                                                       required>

                                            </div>

                                            @error('name')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                        </div>


                                        {{-- Email --}}
                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                Email Address <span class="text-danger">*</span>
                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text bg-light">
                                                    <i class="fa-regular fa-envelope"></i>
                                                </span>

                                                <input type="email"
                                                       name="email"
                                                       class="form-control"
                                                       placeholder="Enter email address"
                                                       value="{{ old('email', $user->email) }}"
                                                       required>

                                            </div>

                                            @error('email')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                        </div>


                                        {{-- Phone --}}
                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                Phone Number <span class="text-danger">*</span>
                                            </label>

                                            <input type="tel"
                                                   name="phone"
                                                   id="manufacturer_phone"
                                                   class="form-control"
                                                   value="{{ old('phone', $user->phone) }}"
                                                   placeholder="Enter phone number"
                                                   autocomplete="tel-national"
                                                   inputmode="tel"
                                                   required>

                                            <input type="hidden"
                                                   name="country_code"
                                                   id="manufacturer_phone_country_code"
                                                   value="{{ old('country_code', $user->country_code ?? '+1') }}">

                                            @error('phone')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                        </div>


                                        {{-- Company Name --}}
                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                Company Name <span class="text-danger">*</span>
                                            </label>

                                            <div class="input-group">

                                                <span class="input-group-text bg-light">
                                                    <i class="fa-regular fa-building"></i>
                                                </span>

                                                <input type="text"
                                                       name="company_name"
                                                       class="form-control"
                                                       placeholder="Enter company name"
                                                       value="{{ old('company_name', $user->company_name) }}"
                                                       required>

                                            </div>

                                            @error('company_name')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                        </div>


                                        <hr class="text-muted">

                                        {{-- Change Password --}}
                                        <h6 class="fw-bold mb-3">
                                            <i class="fa-solid fa-lock text-success me-2"></i>
                                            Change Password
                                        </h6>

                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                New Password
                                            </label>

                                            <input type="password"
                                                   name="password"
                                                   class="form-control"
                                                   placeholder="Enter new password"
                                                   minlength="6"
                                                   autocomplete="new-password">

                                            @error('password')
                                                <div class="text-danger small mt-1">{{ $message }}</div>
                                            @enderror

                                            <small class="text-muted">
                                                Leave blank if you don't want to change password.
                                            </small>

                                        </div>

                                        <div class="mb-3">

                                            <label class="form-label small text-muted">
                                                Confirm Password
                                            </label>

                                            <input type="password"
                                                   name="password_confirmation"
                                                   class="form-control"
                                                   placeholder="Confirm new password"
                                                   minlength="6"
                                                   autocomplete="new-password">

                                        </div>


                                        <button type="submit"
                                                class="btn btn-success rounded-3 px-4 w-100">

                                            <i class="fa-regular fa-floppy-disk me-1"></i>
                                            Update Contact Information

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>


                        {{-- RIGHT COLUMN --}}
                        <div class="col-lg-7">

                            {{-- Business Details + Location --}}
                            <form method="POST"
                                  action="{{ route('seller.profile.business') }}">

                                @csrf

                                {{-- Business Details --}}
                                <div class="card border-0 shadow-sm rounded-4 mb-4">

                                    <div class="card-header bg-white border-bottom py-3 px-4">

                                        <h5 class="fw-bold mb-0">
                                            <span class="bg-success-subtle text-success rounded-3 p-2 me-2">
                                                <i class="fa-regular fa-building"></i>
                                            </span>
                                            Business Details
                                        </h5>

                                    </div>

                                    <div class="card-body p-4">

                                        <div class="row g-3">

                                            <div class="col-md-6">

                                                <label class="form-label small text-muted">
                                                    Business / Company Name
                                                    <span class="text-danger">*</span>
                                                </label>

                                                <input type="text"
                                                       name="business_name"
                                                       class="form-control"
                                                       placeholder="Enter business name"
                                                       value="{{ old('business_name', $user->company_name) }}"
                                                       required>

                                                @error('business_name')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>


                                            <div class="col-md-6">

                                                <label class="form-label small text-muted">
                                                    Business Type <span class="text-danger">*</span>
                                                </label>

                                                <select name="business_type"
                                                        class="form-select"
                                                        required>

                                                    <option value="">Select Business Type</option>

                                                    <option value="Manufacturer"
                                                        {{ old('business_type', $user->business_type) == 'Manufacturer' ? 'selected' : '' }}>
                                                        Manufacturer
                                                    </option>

                                                    <option value="Distributor"
                                                        {{ old('business_type', $user->business_type) == 'Distributor' ? 'selected' : '' }}>
                                                        Distributor
                                                    </option>

                                                    <option value="Supplier"
                                                        {{ old('business_type', $user->business_type) == 'Supplier' ? 'selected' : '' }}>
                                                        Supplier
                                                    </option>

                                                    <option value="Trader"
                                                        {{ old('business_type', $user->business_type) == 'Trader' ? 'selected' : '' }}>
                                                        Trader
                                                    </option>

                                                </select>

                                                @error('business_type')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>


                                            <div class="col-md-6">

                                                <label class="form-label small text-muted">
                                                    GST Number
                                                </label>

                                                <input type="text"
                                                       name="gst"
                                                       class="form-control"
                                                       placeholder="Enter GST number"
                                                       value="{{ old('gst', $user->gst) }}">

                                                @error('gst')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- Business Location --}}
                                <div class="card border-0 shadow-sm rounded-4 mb-4">

                                    <div class="card-header bg-white border-bottom py-3 px-4">

                                        <h5 class="fw-bold mb-0">
                                            <span class="bg-success-subtle text-success rounded-3 p-2 me-2">
                                                <i class="fa-solid fa-location-dot"></i>
                                            </span>
                                            Business Location
                                        </h5>

                                    </div>

                                    <div class="card-body p-4">

                                        <div class="row g-3">

                                            <div class="col-md-6">

                                                <label class="form-label small text-muted">
                                                    Country <span class="text-danger">*</span>
                                                </label>

                                                <select name="country"
                                                        id="country"
                                                        class="form-select"
                                                        required>

                                                    <option value="">Select Country</option>

                                                </select>

                                                @error('country')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>


                                            <div class="col-md-6">

                                                <label class="form-label small text-muted">
                                                    State / Province <span class="text-danger">*</span>
                                                </label>

                                                <select name="state"
                                                        id="state"
                                                        class="form-select"
                                                        required>

                                                    <option value="">Select State</option>

                                                </select>

                                                @error('state')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>


                                            <div class="col-12">

                                                <label class="form-label small text-muted">
                                                    Business Address <span class="text-danger">*</span>
                                                </label>

                                                <textarea name="address"
                                                          class="form-control"
                                                          rows="3"
                                                          placeholder="Enter full business address"
                                                          required>{{ old('address', $user->address) }}</textarea>

                                                @error('address')
                                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                                @enderror

                                            </div>

                                        </div>

                                    </div>

                                </div>


                                {{-- Products & Offerings --}}
                                <div class="card border-0 shadow-sm rounded-4 mb-4">

                                    <div class="card-header bg-white border-bottom py-3 px-4">

                                        <h5 class="fw-bold mb-0">
                                            <span class="bg-success-subtle text-success rounded-3 p-2 me-2">
                                                <i class="fa-solid fa-tags"></i>
                                            </span>
                                            Products & Offerings
                                        </h5>

                                    </div>

                                    <div class="card-body p-4">

                                        <label class="form-label small text-muted">
                                            Products / Services Description
                                        </label>

                                        <textarea name="products_offerings"
                                                  class="form-control"
                                                  rows="4"
                                                  placeholder="Describe your products and offerings">{{ old('products_offerings', $user->products_offerings ?? $user->products_offered ?? '') }}</textarea>

                                        <small class="text-muted">
                                            Describe the products and services offered by your business.
                                        </small>

                                    </div>

                                </div>


                                {{-- Save Business Details --}}
                                <div class="d-flex flex-wrap justify-content-end gap-2 mb-4">

                                    <a href=""
                                       class="btn btn-light border rounded-3 px-4">
                                        Cancel
                                    </a>

                                    <button type="submit"
                                            class="btn btn-success rounded-3 px-4">

                                        <i class="fa-regular fa-floppy-disk me-1"></i>
                                        Save Business Details

                                    </button>

                                </div>

                            </form>

                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</div>


{{-- Country & State Dropdown --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const countrySelect = document.getElementById('country');
    const stateSelect = document.getElementById('state');

    const savedCountry = @json($savedCountry);
    const savedState = @json($savedState);

    fetch('https://countriesnow.space/api/v0.1/countries/states')
        .then(response => {
            if (!response.ok) {
                throw new Error('Unable to load countries');
            }
            return response.json();
        })
        .then(result => {

            window.countriesData = result.data || [];

            countrySelect.innerHTML = '<option value="">Select Country</option>';

            window.countriesData.forEach(country => {

                const option = document.createElement('option');

                option.value = country.name;
                option.textContent = country.name;

                if (country.name === savedCountry) {
                    option.selected = true;
                }

                countrySelect.appendChild(option);

            });

            if (savedCountry) {
                loadStates(savedCountry, savedState);
            }

        })
        .catch(error => {
            console.error('Country loading error:', error);
            countrySelect.innerHTML = '<option value="">Unable to load countries</option>';
        });


    countrySelect.addEventListener('change', function () {
        loadStates(this.value, '');
    });


    function loadStates(countryName, selectedState) {

        stateSelect.innerHTML = '<option value="">Select State</option>';

        const country = (window.countriesData || [])
            .find(item => item.name === countryName);

        if (!country || !country.states) return;

        country.states.forEach(state => {

            const option = document.createElement('option');

            option.value = state.name;
            option.textContent = state.name;

            if (state.name === selectedState) {
                option.selected = true;
            }

            stateSelect.appendChild(option);

        });

    }

});
</script>


{{-- International Phone Input --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const phoneInput = document.querySelector('#manufacturer_phone');
    const countryCodeInput = document.querySelector('#manufacturer_phone_country_code');

    if (!phoneInput || !countryCodeInput || !window.intlTelInput) return;

    const savedCode = countryCodeInput.value || '+1';

    const iti = window.intlTelInput(phoneInput, {
        initialCountry: 'auto',
        separateDialCode: true,
        nationalMode: true,
        countrySearch: true,

        loadUtils: () => import(
            'https://cdn.jsdelivr.net/npm/intl-tel-input@25.10.5/build/js/utils.js'
        )
    });

    // Set saved country code
    const countries = window.intlTelInputGlobals.getCountryData();

    const selectedCountry = countries.find(country =>
        '+' + country.dialCode === savedCode
    );

    if (selectedCountry) {
        iti.setCountry(selectedCountry.iso2);
    }

    function updateCountryCode() {

        const countryData = iti.getSelectedCountryData();

        if (countryData && countryData.dialCode) {
            countryCodeInput.value = '+' + countryData.dialCode;
        }

    }

    updateCountryCode();

    phoneInput.addEventListener('countrychange', updateCountryCode);

    phoneInput.form?.addEventListener('submit', updateCountryCode);

});
</script>


@include('seller.Include.footer')
