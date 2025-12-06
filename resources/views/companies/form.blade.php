{{-- Company Name --}}
<div class="mb-4">
    <label class="form-label fw-bold text-muted">Company Name <span class="text-danger">*</span></label>
    <input type="text" name="name" class="form-control form-control-md rounded-3 @error('name') is-invalid @enderror"
        value="{{ old('name', $company->name ?? '') }}" placeholder="Enter company name" required>
    @error('name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Email --}}
<div class="mb-4">
    <label class="form-label fw-bold text-muted">Email</label>
    <input type="email" name="email"
        class="form-control form-control-md rounded-3 @error('email') is-invalid @enderror"
        value="{{ old('email', $company->email ?? '') }}" placeholder="example@company.com">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

{{-- Logo --}}
<div class="mb-4">
    <label class="form-label fw-bold text-muted d-block">Logo (min: 100x100)</label>

    @unless ($errors->has('logo') || old('delete_logo') == '1')
        @if (isset($company) && $company->logo)
            @php
                $logoPath = $company->logo;
                $logoExists = $logoPath && Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath);
            @endphp

            <div id="current-logo-container">
                <div class="d-flex align-items-center mb-3 p-3 border rounded-3 bg-light">
                    @if ($logoExists)
                        <img src="{{ asset('storage/' . $logoPath) }}" width="80" height="80"
                            class="rounded-3 me-3 border shadow-sm" style="object-fit: cover;">
                    @else
                        <div class="rounded-3 bg-light d-flex align-items-center justify-content-center text-primary fw-bold"
                            style="width: 45px; height: 45px; font-size: 1.2rem;">
                            {{ substr($company->name, 0, 1) }}
                        </div>
                    @endif
                    <span class="text-muted small me-4">Current Logo</span>

                    <button type="button" class="btn btn-sm btn-outline-danger ms-auto" id="cancel-logo-btn">
                        <i class="bi bi-x-lg me-1"></i> Remove Current
                    </button>
                </div>

                <input type="hidden" name="delete_logo" id="delete-logo-flag" value="0">
            </div>
        @endif
    @endunless

    @php
        $showInput = !isset($company) || !$company->logo || $errors->has('logo') || old('delete_logo') == '1';
    @endphp

    <div id="logo-input-wrapper" style="{{ $showInput ? '' : 'display: none;' }}">
        <input type="file" name="logo" id="logo-file-input"
            class="form-control @error('logo') is-invalid @enderror">

        @error('logo')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

</div>

{{-- Website --}}
<div class="mb-4">
    <label class="form-label fw-bold text-muted">Website</label>
    <div class="input-group">
        {{-- Visual Prefix --}}
        <span class="input-group-text fw-bold text-muted rounded-start-3" id="website-prefix">https://</span>

        {{-- Input Field --}}
        <input type="text" name="website" id="website-input"
            class="form-control form-control-md @error('website') is-invalid @enderror" {{-- Display only the domain part in the value --}}
            value="{{ old('website', str_replace(['http://', 'https://'], '', $company->website ?? '')) }}"
            placeholder="www.company.com">
    </div>
    @error('website')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // --- 1. Website Prefix Logic ---
        const websiteInput = document.getElementById('website-input');

        if (websiteInput) {
            // Function to strip common prefixes (https://, http://) for clean display/storage
            function stripPrefix(url) {
                if (!url) return '';
                // Use a regex to remove leading http:// or https://
                return url.replace(/^(https?:\/\/)/i, '');
            }

            // Set the initial value clean
            websiteInput.value = stripPrefix(websiteInput.value);

            // Handle URL paste/input: Strip prefixes immediately to keep the field clean
            websiteInput.addEventListener('input', function() {
                this.value = stripPrefix(this.value);
            });
        }

        // --- 2. Logo Cancel Button Logic (Only on edit page) ---
        const cancelLogoBtn = document.getElementById('cancel-logo-btn');
        const logoInputWrapper = document.getElementById('logo-input-wrapper');
        const logoFileInput = document.getElementById('logo-file-input');
        const deleteLogoFlag = document.getElementById('delete-logo-flag');
        const currentLogoContainer = document.getElementById('current-logo-container');

        if (cancelLogoBtn && logoFileInput && deleteLogoFlag && currentLogoContainer) {
            cancelLogoBtn.addEventListener('click', function(e) {
                e.preventDefault();

                // 1. Set flag to tell controller to delete the current logo
                deleteLogoFlag.value = '1';

                // 2. Show the file input field
                logoInputWrapper.style.display = 'block';

                // 3. Remove the current logo preview and cancel button
                currentLogoContainer.style.display = 'none';

                // Ensure the file input is visually reset
                logoFileInput.value = '';
            });

            // If a user selects a new file AFTER clicking "Remove Current", reset flag
            logoFileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    deleteLogoFlag.value =
                        '0'; // User is uploading new logo instead of deleting old one
                }
            });
        }
    });
</script>
