@extends('layout')

@section('page-title', 'My Profile')

@vite('resources/css/student-nav/profile.css')

@section('content')
<div class="content-wrapper">

    <div class="page-header">
        <h2>
            <i class="bi bi-person-circle"></i>
           {{ Auth::user()->student->first_name ?? 'NoName' }}
            {{ Auth::user()->student->last_name ?? '' }}
        </h2>
    </div>

    @if(session('success'))
        <div class="success-message">
            <i class="bi bi-check-circle-fill"></i> 
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <form action="{{ route('student.profile.update') }}" method="POST" id="profileForm">
        @csrf
        @method('PUT')

        {{-- PERSONAL INFO --}}
        <div class="section-box">
            <div class="section-header personal">
                <span class="icon"><i class="bi bi-person-circle"></i></span> Personal Information
            </div>

            <div class="section-content">
                <div class="grid-3">

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-person"></i></span>
                        <input type="text" value="{{ $student->first_name }}" readonly>
                        <label class="floating-label">First Name</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-person"></i></span>
                        <input type="text" value="{{ $student->middle_name }}" readonly>
                        <label class="floating-label">Middle Name</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-person"></i></span>
                        <input type="text" value="{{ $student->last_name }}" readonly>
                        <label class="floating-label">Last Name</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-calendar-date"></i></span>
                        <input type="date" value="{{ $student->birthday }}" readonly>
                        <label class="floating-label">Birthday</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-gender-ambiguous"></i></span>
                        <input type="text" value="{{ $student->gender }}" readonly>
                        <label class="floating-label">Gender</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-phone"></i></span>
                        <input type="text" id="phone" name="phone" value="{{ $student->phone }}" placeholder=" ">
                        <label class="floating-label">Phone Number (+63)</label>
                    </div>

                </div>
            </div>
        </div>

        {{-- ACCOUNT --}}
        <div class="section-box">
            <div class="section-header account">
                <span class="icon"><i class="bi bi-shield-lock"></i></span> Account Information
            </div>

            <div class="section-content">
                <div class="grid-3">

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-envelope"></i></span>
                        <input type="email" value="{{ $user->email }}" readonly>
                        <label class="floating-label">Email</label>
                    </div>

                    {{-- NEW PASSWORD --}}
                    <div class="input-group password-field" style="grid-column: span 2;">
                        <div class="password-input-wrapper">
                            <span class="input-icon"><i class="bi bi-key"></i></span>
                            <input type="password" id="password" name="password" placeholder=" " autocomplete="new-password">
                            <label class="floating-label">New Password (Leave blank to keep current)</label>

                            <span id="passwordStrengthText" class="password-strength-text"></span>

                            <span class="password-toggle" onclick="togglePassword()">
                                <i id="toggleIcon" class="bi bi-eye"></i>
                            </span>

                            {{-- STRENGTH BAR INSIDE INPUT - BOTTOM BORDER --}}
                            <div class="strength-bar-inside">
                                <div id="strengthBarFill" class="strength-bar-fill"></div>
                            </div>
                        </div>

                        {{-- POPUP REQUIREMENTS --}}
                        <div class="password-popup">
                            <div class="password-popup-title">Password Requirements:</div>
                            <div class="req-item" id="req-lower">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>At least one lowercase letter</span>
                            </div>
                            <div class="req-item" id="req-upper">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>At least one uppercase letter</span>
                            </div>
                            <div class="req-item" id="req-number">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>At least one number</span>
                            </div>
                            <div class="req-item" id="req-consecutive">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>No more than 2 consecutive identical characters</span>
                            </div>
                            <div class="req-item" id="req-account">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>Not the same as account name</span>
                            </div>
                            <div class="req-item" id="req-length">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>Minimum 8 characters</span>
                            </div>
                            <div class="req-item" id="req-common">
                                <i class="req-icon bi bi-x-circle text-danger"></i> 
                                <span>Not a common password</span>
                            </div>
                        </div>
                    </div>

                </div>
                <div class="validation-error" id="passwordValidationError">
                    <i class="bi bi-exclamation-circle-fill"></i> 
                    <span>Please create a stronger password that meets all requirements.</span>
                </div>
            </div>
        </div>

       {{-- ADDRESS --}}
<div class="section-box">
    <div class="section-header" style="border-left-color:#10b981;">
        <span class="icon"><i class="bi bi-house-door"></i></span> Address
    </div>

    <div class="section-content">
        <div class="grid-3">

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-house"></i></span>
                <input type="text" name="house_no" placeholder=" ">
                <label class="floating-label">House No.</label>
            </div>

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-geo-alt"></i></span>
                <input type="text" name="street" placeholder=" " required>
                <label class="floating-label">Street</label>
            </div>

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-globe"></i></span>
                <select name="province" id="provinceSelect" required>
                    <option value="">Loading provinces...</option>
                </select>
                <label class="floating-label">Province</label>
            </div>

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-building"></i></span>
                <select name="city" id="citySelect" required disabled>
                    <option value="">Select province first</option>
                </select>
                <label class="floating-label">City/Municipality</label>
            </div>

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-geo-alt"></i></span>
                <select name="barangay" id="barangaySelect" required disabled>
                    <option value="">Select city first</option>
                </select>
                <label class="floating-label">Barangay</label>
            </div>

            <div class="input-group">
                <span class="input-icon"><i class="bi bi-123"></i></span>
                <input type="text" name="zip" id="zipCode" placeholder=" " readonly>
                <label class="floating-label">ZIP Code</label>
            </div>

        </div>
    </div>
</div>


        {{-- ACADEMIC INFO --}}
        <div class="section-box">
            <div class="section-header academic">
                <span class="icon"><i class="bi bi-mortarboard"></i></span> Academic Information
            </div>

            <div class="section-content">
                <div class="grid-3">

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-calendar-range"></i></span>
                        <input type="text" value="{{ $student->academic_year }}" readonly>
                        <label class="floating-label">Academic Year</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-person-badge"></i></span>
                        <input type="text" value="{{ $student->student_number }}" readonly>
                        <label class="floating-label">Student Number</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-card-list"></i></span>
                        <input type="text" value="{{ $student->lrn }}" readonly>
                        <label class="floating-label">LRN</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-bank"></i></span>
                        <input type="text" value="{{ $student->college }}" readonly>
                        <label class="floating-label">College</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-book"></i></span>
                        <input type="text" value="{{ $student->course }}" readonly>
                        <label class="floating-label">Course</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-layer-forward"></i></span>
                        <input type="text" value="{{ $student->year_level }}" readonly>
                        <label class="floating-label">Year Level</label>
                    </div>

                    <div class="input-group">
                        <span class="input-icon"><i class="bi bi-bookmark"></i></span>
                        <input type="text" value="{{ $student->section }}" readonly>
                        <label class="floating-label">Section</label>
                    </div>

                </div>
            </div>
        </div>

        <div style="text-align:right;">
            <button type="submit" class="btn-submit" id="submitBtn">
                <i class="bi bi-save"></i> Save Changes
            </button>
        </div>

    </form>
</div>

{{-- JS --}}
<script>

// PHONE FORMAT
const phone = document.getElementById("phone");
if (phone.value && !phone.value.startsWith("+63")) {
    phone.value = "+63 " + phone.value;
}

phone.addEventListener("input", function () {
    let x = this.value.replace(/\D/g, "");
    if (!x.startsWith("63")) x = "63" + x;
    x = x.substring(0, 12);
    let f = "+" + x.substring(0,2);
    if (x.length > 2) f += " " + x.substring(2,5);
    if (x.length > 5) f += " " + x.substring(5,8);
    if (x.length > 8) f += " " + x.substring(8,12);
    this.value = f;
});

// PHILIPPINE ADDRESS API INTEGRATION WITH ZIP CODE LOOKUP
const API_BASE_URL = 'https://psgc.gitlab.io/api';

let provincesData = [];
let citiesData = [];
let barangaysData = [];

// Fetch provinces on page load
async function loadProvinces() {
    try {
        const response = await fetch(`${API_BASE_URL}/provinces/`);
        const data = await response.json();
        provincesData = data;
        
        const provinceSelect = document.getElementById('provinceSelect');
        provinceSelect.innerHTML = '<option value="">Select Province</option>';
        
        data.sort((a, b) => a.name.localeCompare(b.name)).forEach(province => {
            provinceSelect.innerHTML += `<option value="${province.code}" data-name="${province.name}">${province.name}</option>`;
        });
        
        console.log('✅ Provinces loaded successfully');
    } catch (error) {
        console.error('❌ Error loading provinces:', error);
        document.getElementById('provinceSelect').innerHTML = '<option value="">Error loading provinces</option>';
    }
}

// Load cities when province is selected
document.getElementById('provinceSelect').addEventListener('change', async function() {
    const provinceCode = this.value;
    const citySelect = document.getElementById('citySelect');
    const barangaySelect = document.getElementById('barangaySelect');
    const zipCode = document.getElementById('zipCode');
    
    // Reset dependent fields
    citySelect.innerHTML = '<option value="">Select City/Municipality</option>';
    citySelect.disabled = true;
    barangaySelect.innerHTML = '<option value="">Select city first</option>';
    barangaySelect.disabled = true;
    zipCode.value = '';
    
    if (!provinceCode) return;
    
    try {
        citySelect.innerHTML = '<option value="">Loading cities...</option>';
        
        const response = await fetch(`${API_BASE_URL}/provinces/${provinceCode}/cities-municipalities/`);
        const data = await response.json();
        citiesData = data;
        
        citySelect.innerHTML = '<option value="">Select City/Municipality</option>';
        
        data.sort((a, b) => a.name.localeCompare(b.name)).forEach(city => {
            citySelect.innerHTML += `<option value="${city.code}" data-name="${city.name}">${city.name}</option>`;
        });
        
        citySelect.disabled = false;
        console.log(`✅ Loaded ${data.length} cities/municipalities`);
    } catch (error) {
        console.error('❌ Error loading cities:', error);
        citySelect.innerHTML = '<option value="">Error loading cities</option>';
    }
});

// Load barangays and ZIP code when city is selected
document.getElementById('citySelect').addEventListener('change', async function() {
    const cityCode = this.value;
    const cityName = this.options[this.selectedIndex].dataset.name;
    const barangaySelect = document.getElementById('barangaySelect');
    const zipCode = document.getElementById('zipCode');
    const provinceSelect = document.getElementById('provinceSelect');
    const provinceName = provinceSelect.options[provinceSelect.selectedIndex].dataset.name;
    
    // Reset barangay field
    barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
    barangaySelect.disabled = true;
    zipCode.value = '';
    
    if (!cityCode) return;
    
    try {
        // Load barangays
        barangaySelect.innerHTML = '<option value="">Loading barangays...</option>';
        
        const response = await fetch(`${API_BASE_URL}/cities-municipalities/${cityCode}/barangays/`);
        const data = await response.json();
        barangaysData = data;
        
        barangaySelect.innerHTML = '<option value="">Select Barangay</option>';
        
        data.sort((a, b) => a.name.localeCompare(b.name)).forEach(barangay => {
            barangaySelect.innerHTML += `<option value="${barangay.code}" data-name="${barangay.name}">${barangay.name}</option>`;
        });
        
        barangaySelect.disabled = false;
        console.log(`✅ Loaded ${data.length} barangays`);
        
        // Fetch ZIP code from Laravel backend
        await fetchZipCodeFromBackend(cityName, provinceName);
    } catch (error) {
        console.error('❌ Error loading barangays:', error);
        barangaySelect.innerHTML = '<option value="">Error loading barangays</option>';
    }
});

// Fetch ZIP code from Laravel API
async function fetchZipCodeFromBackend(cityName, provinceName) {
    const zipCode = document.getElementById('zipCode');
    
    // Show loading state
    zipCode.value = 'Loading...';
    zipCode.setAttribute('readonly', 'readonly');
    
    console.log(`🔍 Fetching ZIP code for: ${cityName}, ${provinceName}`);
    
    try {
        const url = `/api/address/zip-code?city=${encodeURIComponent(cityName)}&province=${encodeURIComponent(provinceName)}`;
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.success && data.zip_code) {
            zipCode.value = data.zip_code;
            zipCode.setAttribute('readonly', 'readonly');
            zipCode.style.backgroundColor = '#f0fdf4';
            zipCode.style.borderColor = '#10b981';
            console.log(`✅ ZIP code found: ${data.zip_code}`);
        } else {
            // If not found, allow manual entry
            zipCode.value = '';
            zipCode.removeAttribute('readonly');
            zipCode.style.backgroundColor = '#fffbeb';
            zipCode.style.borderColor = '#f59e0b';
            zipCode.placeholder = ' ';
            zipCode.setAttribute('title', 'ZIP code not found in database, please enter manually');
            console.log(`⚠️ ZIP code not found for: ${cityName}, ${provinceName}`);
            
            // Show a subtle notification
            showZipNotification('ZIP code not found. Please enter manually.');
        }
    } catch (error) {
        console.error('❌ Error fetching ZIP code:', error);
        zipCode.value = '';
        zipCode.removeAttribute('readonly');
        zipCode.style.backgroundColor = '#fef2f2';
        zipCode.style.borderColor = '#ef4444';
        zipCode.placeholder = ' ';
        zipCode.setAttribute('title', 'Error loading ZIP code, please enter manually');
        
        showZipNotification('Error loading ZIP code. Please enter manually.', 'error');
    }
}

// Show notification for ZIP code status
function showZipNotification(message, type = 'warning') {
    const existingNotif = document.getElementById('zipNotification');
    if (existingNotif) {
        existingNotif.remove();
    }
    
    const notification = document.createElement('div');
    notification.id = 'zipNotification';
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        bottom: 20px;
        right: 20px;
        padding: 12px 20px;
        background: ${type === 'error' ? '#ef4444' : '#f59e0b'};
        color: white;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        font-size: 14px;
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;
    
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add CSS animations for notification
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(400px);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
    
    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(400px);
            opacity: 0;
        }
    }
`;
document.head.appendChild(style);

// Load provinces when page loads
document.addEventListener('DOMContentLoaded', function() {
    loadProvinces();
    console.log('🚀 Address form initialized with ZIP code lookup');
});

// Update form submission to use actual names instead of codes
document.getElementById('studentForm').addEventListener('submit', function(e) {
    // Get the selected option elements
    const provinceSelect = document.getElementById('provinceSelect');
    const citySelect = document.getElementById('citySelect');
    const barangaySelect = document.getElementById('barangaySelect');
    
    // Get the actual names from data attributes
    const selectedProvince = provinceSelect.options[provinceSelect.selectedIndex];
    const selectedCity = citySelect.options[citySelect.selectedIndex];
    const selectedBarangay = barangaySelect.options[barangaySelect.selectedIndex];
    
    // Create hidden inputs with the actual names
    if (selectedProvince && selectedProvince.dataset.name) {
        const provinceInput = document.createElement('input');
        provinceInput.type = 'hidden';
        provinceInput.name = 'province_name';
        provinceInput.value = selectedProvince.dataset.name;
        this.appendChild(provinceInput);
    }
    
    if (selectedCity && selectedCity.dataset.name) {
        const cityInput = document.createElement('input');
        cityInput.type = 'hidden';
        cityInput.name = 'city_name';
        cityInput.value = selectedCity.dataset.name;
        this.appendChild(cityInput);
    }
    
    if (selectedBarangay && selectedBarangay.dataset.name) {
        const barangayInput = document.createElement('input');
        barangayInput.type = 'hidden';
        barangayInput.name = 'barangay_name';
        barangayInput.value = selectedBarangay.dataset.name;
        this.appendChild(barangayInput);
    }
    
    console.log('📤 Form submitted with address data');
});


// PASSWORD TOGGLE
function togglePassword() {
    const p = document.getElementById("password");
    const icon = document.getElementById("toggleIcon");

    if (p.type === "password") {
        p.type = "text";
        icon.classList.remove("bi-eye");
        icon.classList.add("bi-eye-slash");
    } else {
        p.type = "password";
        icon.classList.remove("bi-eye-slash");
        icon.classList.add("bi-eye");
    }
}

// PASSWORD REQUIREMENTS + STRENGTH
const passwordInput = document.getElementById("password");
const strengthBarFill = document.getElementById("strengthBarFill");
const strengthText = document.getElementById("passwordStrengthText");
const validationError = document.getElementById("passwordValidationError");
const submitBtn = document.getElementById("submitBtn");

const reqLower = document.getElementById("req-lower").querySelector(".req-icon");
const reqUpper = document.getElementById("req-upper").querySelector(".req-icon");
const reqNumber = document.getElementById("req-number").querySelector(".req-icon");
const reqConsecutive = document.getElementById("req-consecutive").querySelector(".req-icon");
const reqAccount = document.getElementById("req-account").querySelector(".req-icon");
const reqLength = document.getElementById("req-length").querySelector(".req-icon");
const reqCommon = document.getElementById("req-common").querySelector(".req-icon");

let isPasswordValid = false;

// Common passwords list
const commonPasswords = ['password', '12345678', 'qwerty', 'abc123', 'password123', '123456789'];

passwordInput.addEventListener("input", function () {
    const pwd = this.value;
    
    // If password is empty, reset everything
    if (pwd === "") {
        strengthBarFill.className = "strength-bar-fill";
        strengthText.textContent = "";
        isPasswordValid = true; // Allow empty password (won't update)
        validationError.classList.remove("show");
        return;
    }

    let strength = 0;

    const checks = {
        length: pwd.length >= 8,
        upper: /[A-Z]/.test(pwd),
        lower: /[a-z]/.test(pwd),
        number: /[0-9]/.test(pwd),
        noConsecutive: !/(.)\1{2,}/.test(pwd),
        notCommon: !commonPasswords.includes(pwd.toLowerCase()),
        notAccountName: true
    };

    function updateReqIcon(req, status) {
        req.classList.remove("bi-x-circle", "text-danger", "bi-check-circle", "text-success");
        req.classList.add(status ? "bi-check-circle" : "bi-x-circle");
        req.classList.add(status ? "text-success" : "text-danger");
    }

    updateReqIcon(reqLower, checks.lower);
    updateReqIcon(reqUpper, checks.upper);
    updateReqIcon(reqNumber, checks.number);
    updateReqIcon(reqConsecutive, checks.noConsecutive);
    updateReqIcon(reqAccount, checks.notAccountName);
    updateReqIcon(reqLength, checks.length);
    updateReqIcon(reqCommon, checks.notCommon);

    strength = Object.values(checks).filter(Boolean).length;
    isPasswordValid = Object.values(checks).every(Boolean);

    strengthBarFill.className = "strength-bar-fill";

    if (strength <= 2) {
        strengthBarFill.classList.add("fill-1");
        strengthText.textContent = "Very Weak";
        strengthText.style.color = "#e74c3c";
    } else if (strength <= 4) {
        strengthBarFill.classList.add("fill-2");
        strengthText.textContent = "Weak";
        strengthText.style.color = "#e67e22";
    } else if (strength <= 5) {
        strengthBarFill.classList.add("fill-3");
        strengthText.textContent = "Medium";
        strengthText.style.color = "#f39c12";
    } else {
        strengthBarFill.classList.add("fill-4");
        strengthText.textContent = "Strong";
        strengthText.style.color = "#27ae60";
    }

    if (isPasswordValid) {
        validationError.classList.remove("show");
    }
});

// FORM VALIDATION
document.getElementById("profileForm").addEventListener("submit", function(e) {
    const pwd = passwordInput.value;
    
    // Only validate if user entered a password
    if (pwd !== "" && !isPasswordValid) {
        e.preventDefault();
        validationError.classList.add("show");
        passwordInput.focus();
        passwordInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    validationError.classList.remove("show");
});

</script>

@endsection