<div class="mb-3">
    <label class="form-label fw-bold text-muted">First Name <span class="text-danger">*</span></label>
    <input type="text" name="first_name" id="first-name-input"
        class="form-control form-control-md rounded-3 @error('first_name') is-invalid @enderror"
        value="{{ old('first_name', $employee->first_name ?? '') }}" placeholder="Enter employee name" required 
        pattern="[A-Za-z\s\-]+" title="Only letters, spaces, and hyphens allowed.">
    @error('first_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-bold text-muted">Last Name <span class="text-danger">*</span></label>
    <input type="text" name="last_name" id="last-name-input"
        class="form-control form-control-md rounded-3 @error('last_name') is-invalid @enderror"
        value="{{ old('last_name', $employee->last_name ?? '') }}" placeholder="Enter employee name" required
        pattern="[A-Za-z\s\-]+" title="Only letters, spaces, and hyphens allowed.">
    @error('last_name')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-bold text-muted">Company <span class="text-danger">*</span></label>
    <select name="company_id" class="form-select" required>
        @foreach ($companies as $company)
            <option value="{{ $company->id }}" @selected(old('company_id', $employee->company_id ?? '') == $company->id)>
                {{ $company->name }}
            </option>
        @endforeach
    </select>
</div>

<div class="mb-3">
    <label class="form-label fw-bold text-muted">Email</label>
    <input type="email" name="email"
        class="form-control form-control-md rounded-3 @error('email') is-invalid @enderror"
        value="{{ old('email', $employee->email ?? '') }}" placeholder="employee@company.com">
    @error('email')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label class="form-label fw-bold text-muted">Phone</label>
    <div class="input-group">
        <input type="tel"
           id="phone-input"
           name="phone_display"
           class="form-control form-control-md rounded-3 @error('phone') is-invalid @enderror"
           placeholder="e.g. 123456789">

        <input type="hidden" name="phone" id="full_phone_number">
        <input type="hidden" name="phone_country" id="phone_country">
    </div>

    @error('phone')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const input = document.querySelector("#phone-input");
        const hiddenPhone = document.querySelector("#full_phone_number");
        const hiddenCountry = document.querySelector("#phone_country");
        const firstNameInput = document.querySelector("#first-name-input");
        const lastNameInput = document.querySelector("#last-name-input");
        const form = input.closest('form');

        const iti = window.intlTelInput(input, {
            initialCountry: "my",
            separateDialCode: false,
            formatOnDisplay: false,
            autoPlaceholder: "off",
            utilsScript: "https://cdn.jsdelivr.net/npm/intl-tel-input@19.2.16/build/js/utils.js",
            preferredCountries: ["my", "sg", "th", "id", "us"],
        });

        const errorMap = [
            "Invalid phone number.",
            "Not a valid phone number format.",
            "Phone number is too short.",
            "Phone number is too long.",
            "Invalid phone number.",
            "Invalid country code."
        ];

        @if (isset($employee) && !empty($employee->phone))
            const existingPhone = "+{{ $employee->phone }}";
            iti.setNumber(existingPhone);
            
            const countryData = iti.getSelectedCountryData();
            const dialCode = '+' + countryData.dialCode;
            
            const numberPart = existingPhone.replace('+' + countryData.dialCode, '');
            
            input.value = dialCode + ' ' + numberPart;
        @else
            const countryData = iti.getSelectedCountryData();
            input.value = '+' + countryData.dialCode + ' ';
        @endif

        input.addEventListener('countrychange', function() {
            const countryData = iti.getSelectedCountryData();
            const newDialCode = '+' + countryData.dialCode;
            const currentValue = input.value.trim();
            
            const oldDialCodeMatch = currentValue.match(/^\+\d+/);
            const oldDialCode = oldDialCodeMatch ? oldDialCodeMatch[0] : '';
            
            let numberPart = currentValue.replace(oldDialCode, '').trim();
            
            input.value = newDialCode + ' ' + numberPart;
            
            setTimeout(() => {
                input.setSelectionRange(input.value.length, input.value.length);
            }, 0);
        });

        input.addEventListener('keydown', function(e) {
            const countryData = iti.getSelectedCountryData();
            const dialCode = '+' + countryData.dialCode;
            const cursorPosition = this.selectionStart;
            
            if ((e.key === 'Backspace' || e.key === 'Delete') && cursorPosition <= dialCode.length + 1) {
                e.preventDefault();
            }
        });

        input.addEventListener('keypress', function(e) {
            if (e.key.match(/[^0-9]/) && e.key.length === 1 && !e.ctrlKey && !e.metaKey) {
                e.preventDefault();
            }
        });

        function preventInvalidNameChars(e) {
            if (e.key.match(/[^A-Za-z\s\-]/) && e.key.length === 1) {
                e.preventDefault();
            }
        }

        if (firstNameInput) {
            firstNameInput.addEventListener('keypress', preventInvalidNameChars);
        }
        if (lastNameInput) {
            lastNameInput.addEventListener('keypress', preventInvalidNameChars);
        }

        input.addEventListener('input', function() {
            const countryData = iti.getSelectedCountryData();
            const dialCode = '+' + countryData.dialCode;
            
            if (!this.value.startsWith(dialCode)) {
                const numbersOnly = this.value.replace(/\D/g, '');
                const withoutDialCode = numbersOnly.replace(countryData.dialCode, '');
                this.value = dialCode + ' ' + withoutDialCode;
                return;
            }

            const afterDialCode = this.value.substring(dialCode.length);
            if (afterDialCode && !afterDialCode.startsWith(' ')) {
                this.value = dialCode + ' ' + afterDialCode.trim();
            }
        });

        input.addEventListener('paste', function(e) {
            e.preventDefault();
            const pastedText = (e.clipboardData || window.clipboardData).getData('text');
            const countryData = iti.getSelectedCountryData();
            const dialCode = '+' + countryData.dialCode;
            
            let numberPart = pastedText.replace(/^\+?\d+\s*/, '').replace(/\D/g, '');
            
            if (!numberPart) {
                numberPart = pastedText.replace(/\D/g, '');
                numberPart = numberPart.replace(new RegExp('^' + countryData.dialCode), '');
            }
            
            const cursorPos = this.selectionStart;
            const currentValue = this.value;
            
            if (cursorPos > dialCode.length) {
                const beforeCursor = currentValue.substring(0, cursorPos);
                const afterCursor = currentValue.substring(this.selectionEnd);
                
                const numberBefore = beforeCursor.replace(dialCode, '').trim().replace(/\D/g, '');
                const numberAfter = afterCursor.trim().replace(/\D/g, '');
                
                const finalNumber = numberBefore + numberPart + numberAfter;
                this.value = dialCode + ' ' + finalNumber;
            } else {
                const existingNumber = currentValue.replace(dialCode, '').trim().replace(/\D/g, '');
                this.value = dialCode + ' ' + numberPart + existingNumber;
            }
            
            const newCursorPos = dialCode.length + 1 + numberPart.length;
            this.setSelectionRange(newCursorPos, newCursorPos);
        });

        form.addEventListener("submit", function(event) {
            const countryData = iti.getSelectedCountryData();
            const dialCode = countryData.dialCode;
            const countryIso = countryData.iso2;
            
            hiddenCountry.value = countryIso;

            const fullValue = input.value.trim();
            const allDigits = fullValue.replace(/\D/g, '');
            
            const numberWithoutDialCode = allDigits.replace(dialCode, '');
            
            if (!numberWithoutDialCode) {
                hiddenPhone.value = '';
                return;
            } else {

                const fullInternationalNumber = '+' + allDigits;
                
                iti.setNumber(fullInternationalNumber);

                if (!iti.isValidNumber()) {
                    event.preventDefault();

                    input.value = fullValue;

                    const errorCode = iti.getValidationError();
                    const errorMessage = errorMap[errorCode] || errorMap[0];
                    
                    let errorDiv = input.parentElement.querySelector('.invalid-feedback');
                    if (!errorDiv) {
                        errorDiv = document.createElement('div');
                        errorDiv.className = 'invalid-feedback d-block';
                        input.parentElement.appendChild(errorDiv);
                    }

                    errorDiv.textContent = errorMessage; 
                    input.classList.add('is-invalid');

                    input.addEventListener('input', function removeError() {
                        input.classList.remove('is-invalid');
                        const existingError = input.closest('.mb-3').querySelector('.invalid-feedback.d-block');
                        if (existingError) {
                            existingError.remove();
                        }
                        input.removeEventListener('input', removeError);
                    }, { once: true });
                    
                    return false;
                }

                const fullNumberWithPlus = iti.getNumber();

                hiddenPhone.value = fullNumberWithPlus.replace("+", "");

            }
        });
    });
</script>
