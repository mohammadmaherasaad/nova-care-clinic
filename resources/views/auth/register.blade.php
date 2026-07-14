@extends('layouts.guest')
@section('title', 'Register')

@section('content')
<div class="min-h-screen flex items-center justify-center p-6 bg-gray-50">
    <div class="w-full max-w-lg">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center mb-6">
                <img src="{{ asset('images/novacare-logo.svg') }}" alt="NovaCare" class="h-12">
            </a>
            <h2 class="text-3xl font-bold text-gray-900">Create your account</h2>
            <p class="text-gray-500 mt-1">Register as a patient to book appointments</p>
        </div>

        <div class="card">
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700">
                    @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('register.post') }}" class="space-y-5">
                @csrf
                <div class="grid grid-cols-2 gap-4">

                    <div class="col-span-2">
                        <label class="form-label">Full Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="form-input" placeholder="John Smith"
                               @error('name') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>
                        @error('name') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="col-span-2">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" id="email-input" value="{{ old('email') }}" required
                               class="form-input" placeholder="you@example.com"
                               oninput="checkEmail(this.value)"
                               @error('email') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>

                        <div id="email-check" class="mt-3 p-3 bg-gray-50 rounded-xl border border-gray-100 hidden">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span id="req-email-format-icon" class="text-sm leading-none">○</span>
                                <span id="req-email-format-text" class="text-xs text-gray-500">Valid format (user@domain.com)</span>
                            </div>
                            <div class="flex items-center gap-2 mb-1.5">
                                <span id="req-email-length-icon" class="text-sm leading-none">○</span>
                                <span id="req-email-length-text" class="text-xs text-gray-500">Username at least 3 characters (before @)</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="req-email-tld-icon" class="text-sm leading-none">○</span>
                                <span id="req-email-tld-text" class="text-xs text-gray-500">Valid domain extension (.com, .net, .org, .jo …)</span>
                            </div>
                        </div>
                    </div>

                    {{-- Password --}}
                    <div class="col-span-2">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="pwd-input" required class="form-input" placeholder="Min. 8 characters"
                               oninput="checkPassword(this.value)"
                               @error('password') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>

                        {{-- Strength indicator --}}
                        <div id="pwd-strength" class="mt-3 p-3 bg-gray-50 rounded-xl border border-gray-100 hidden">
                            {{-- Length requirement --}}
                            <div class="flex items-center gap-2 mb-2">
                                <span id="req-length-icon" class="text-sm leading-none">○</span>
                                <span id="req-length-text" class="text-xs text-gray-500">8 characters minimum</span>
                            </div>
                            <p class="text-xs text-gray-600 font-semibold mb-1.5">Must meet two of the following:</p>
                            <div class="space-y-1.5 pl-1">
                                <div class="flex items-center gap-2">
                                    <span id="req-upper-icon" class="text-sm leading-none">○</span>
                                    <span id="req-upper-text" class="text-xs text-gray-500">One uppercase letter</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span id="req-lower-icon" class="text-sm leading-none">○</span>
                                    <span id="req-lower-text" class="text-xs text-gray-500">One lowercase letter</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span id="req-number-icon" class="text-sm leading-none">○</span>
                                    <span id="req-number-text" class="text-xs text-gray-500">One number</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span id="req-special-icon" class="text-sm leading-none">○</span>
                                    <span id="req-special-text" class="text-xs text-gray-500">One special character (e.g. ~!@#$%^&*)</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Confirm Password --}}
                    <div class="col-span-2">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="pwd-confirm" required class="form-input" placeholder="Repeat password"
                               oninput="checkMatch()"
                               @error('password') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>
                        <p id="pwd-match-msg" class="text-xs mt-1 hidden"></p>
                    </div>

                    <div class="col-span-2">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" name="phone" id="phone-input" value="{{ old('phone') }}"
                               class="form-input" placeholder="07X XXXX XXX"
                               inputmode="numeric"
                               oninput="onPhoneInput(this)"
                               maxlength="10"
                               @error('phone') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>

                        <div id="phone-check" class="mt-2 p-3 bg-gray-50 rounded-xl border border-gray-100 hidden">
                            <div class="flex items-center gap-2 mb-1.5">
                                <span id="req-phone-prefix-icon" class="text-sm leading-none">○</span>
                                <span id="req-phone-prefix-text" class="text-xs text-gray-500">Must start with 077, 078, or 079</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <span id="req-phone-length-icon" class="text-sm leading-none">○</span>
                                <span id="req-phone-length-text" class="text-xs text-gray-500">Exactly 10 digits</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Gender <span class="text-red-500">*</span></label>
                        <div id="gender-container" class="flex flex-col gap-2 mt-1">
                            <label class="gender-option flex items-center gap-3 px-3 py-2.5 rounded-xl border-2 cursor-pointer transition-all select-none
                                {{ old('gender') === 'male' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300' }}">
                                <input type="radio" name="gender" value="male" required
                                       {{ old('gender') === 'male' ? 'checked' : '' }}
                                       class="w-4 h-4 accent-blue-600">
                                <span class="text-sm font-medium text-gray-700">Male</span>
                            </label>
                            <label class="gender-option flex items-center gap-3 px-3 py-2.5 rounded-xl border-2 cursor-pointer transition-all select-none
                                {{ old('gender') === 'female' ? 'border-blue-500 bg-blue-50' : 'border-gray-200 hover:border-gray-300' }}">
                                <input type="radio" name="gender" value="female" required
                                       {{ old('gender') === 'female' ? 'checked' : '' }}
                                       class="w-4 h-4 accent-blue-600">
                                <span class="text-sm font-medium text-gray-700">Female</span>
                            </label>
                        </div>
                        @error('gender') <p class="text-xs text-red-500 mt-1">{{ $message }}</p> @enderror
                        <p id="gender-error-msg" class="text-xs text-red-500 mt-1 hidden">Please select your gender</p>
                    </div>

                    <div class="col-span-2">
                        <label class="form-label">Date of Birth</label>
                        <input type="date" name="date_of_birth" id="dob-input"
                               value="{{ old('date_of_birth', '2000-01-01') }}" required class="form-input"
                               max="{{ now()->subYears(18)->format('Y-m-d') }}"
                               onchange="checkDob(this.value)"
                               @error('date_of_birth') style="border-color:#f87171;box-shadow:0 0 0 1px #f87171" @enderror>
                        <p id="dob-msg" class="text-xs mt-1.5 hidden"></p>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full justify-center py-3 text-base">Create Account</button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-500">
                Already have an account?
                <a href="{{ route('login') }}" class="text-blue-600 font-medium hover:underline">Sign In</a>
            </p>
        </div>
    </div>
</div>

<script>
// ── Email validation ──
const VALID_TLDS = new Set([
    'com','net','org','edu','gov','mil','int','info','biz','name','pro',
    'io','ai','app','dev','tech','online','site','store','shop','blog','co',
    'us','uk','ca','de','fr','jp','au','in','br','it','nl','es','ru','cn',
    'me','tv','jo','sa','ae','eg','ma','pk','ng','za','qa','kw','bh','tn',
    'ly','ph','mx','ar','cl','nz','sg','hk','id','th','my','ie','se','no',
    'dk','fi','pl','pt','gr','at','ch','be','ua','ge','am','az','kz','bd',
    'lk','np','tw','kr','ps','lb','iq','sy','ye','dz','et','gh','tz','ke'
]);

function checkEmail(val) {
    const box = document.getElementById('email-check');
    if (!val) { box.classList.add('hidden'); return; }
    box.classList.remove('hidden');

    const parts = val.split('@');
    const hasValidFormat = parts.length === 2
        && /^[a-zA-Z0-9._%+\-]+$/.test(parts[0])
        && /^[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/.test(parts[1]);

    const hasMinLength = hasValidFormat && parts[0].length >= 3;

    let hasValidTld = false;
    if (hasValidFormat) {
        const domainParts = parts[1].toLowerCase().split('.');
        const tld = domainParts[domainParts.length - 1];
        hasValidTld = VALID_TLDS.has(tld);
    }

    setReq('email-format', hasValidFormat);
    setReq('email-length', hasMinLength);
    setReq('email-tld', hasValidTld);
    setFieldBorder(document.getElementById('email-input'), hasValidFormat && hasMinLength && hasValidTld);
}

let passwordValid = false;

// ── Field border helper ──
function setFieldBorder(el, valid) {
    if (!el) return;
    if (valid) {
        el.style.borderColor = '';
        el.style.boxShadow   = '';
    } else {
        el.style.borderColor = '#f87171';
        el.style.boxShadow   = '0 0 0 1px #f87171';
    }
}

// ── Password validation ──
function setReq(id, met) {
    const icon = document.getElementById('req-' + id + '-icon');
    const text = document.getElementById('req-' + id + '-text');
    if (met) {
        icon.textContent = '✓';
        icon.style.color = '#16a34a';
        icon.style.fontWeight = '700';
        text.style.color = '#16a34a';
    } else {
        icon.textContent = '○';
        icon.style.color = '#9ca3af';
        icon.style.fontWeight = '400';
        text.style.color = '#6b7280';
    }
}

function checkPassword(val) {
    const box = document.getElementById('pwd-strength');
    if (val.length === 0) { box.classList.add('hidden'); return; }
    box.classList.remove('hidden');

    const hasLength  = val.length >= 8;
    const hasUpper   = /[A-Z]/.test(val);
    const hasLower   = /[a-z]/.test(val);
    const hasNumber  = /[0-9]/.test(val);
    const hasSpecial = /[~!@#$%^&*()\-_=+\[\]{};:'",.<>/?\\|]/.test(val);

    const metCount = [hasUpper, hasLower, hasNumber, hasSpecial].filter(Boolean).length;
    passwordValid  = hasLength && metCount >= 2;

    setReq('length', hasLength);
    setReq('upper',  hasUpper);
    setReq('lower',  hasLower);
    setReq('number', hasNumber);
    setReq('special', hasSpecial);
    setFieldBorder(document.getElementById('pwd-input'), passwordValid);

    checkMatch();
}

function checkMatch() {
    const pwd     = document.getElementById('pwd-input').value;
    const confirm = document.getElementById('pwd-confirm').value;
    const msg     = document.getElementById('pwd-match-msg');

    if (confirm.length === 0) { msg.classList.add('hidden'); return; }

    msg.classList.remove('hidden');
    const matching = pwd === confirm;
    if (matching) {
        msg.textContent = '✓ Passwords match';
        msg.style.color = '#16a34a';
    } else {
        msg.textContent = '✗ Passwords do not match';
        msg.style.color = '#dc2626';
    }
    setFieldBorder(document.getElementById('pwd-confirm'), matching);
}

// ── Phone validation ──
function onPhoneInput(input) {
    input.value = input.value.replace(/[^0-9]/g, '');

    const val = input.value;
    const box = document.getElementById('phone-check');

    if (!val) { box.classList.add('hidden'); return; }
    box.classList.remove('hidden');

    const validPrefix = /^07[789]/.test(val);
    const validLength = val.length === 10;

    setReq('phone-prefix', validPrefix);
    setReq('phone-length', validLength);
    setFieldBorder(input, validPrefix && validLength);
}

// ── Gender radio highlight + validation ──
document.querySelectorAll('input[name="gender"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll('.gender-option').forEach(opt => {
            opt.classList.remove('border-blue-500', 'bg-blue-50', 'border-red-400');
            opt.classList.add('border-gray-200');
        });
        radio.closest('.gender-option').classList.add('border-blue-500', 'bg-blue-50');
        radio.closest('.gender-option').classList.remove('border-gray-200');
        document.getElementById('gender-error-msg').classList.add('hidden');
    });
});

// ── Form submit: validate gender + password ──
document.querySelector('form').addEventListener('submit', function(e) {
    let blocked = false;

    // Gender check
    const selected = document.querySelector('input[name="gender"]:checked');
    if (!selected) {
        blocked = true;
        document.querySelectorAll('.gender-option').forEach(opt => {
            opt.classList.remove('border-gray-200', 'border-blue-500');
            opt.classList.add('border-red-400');
        });
        document.getElementById('gender-error-msg').classList.remove('hidden');
    }

    // Password complexity check
    const pwdVal = document.getElementById('pwd-input').value;
    if (pwdVal.length > 0 && !passwordValid) {
        blocked = true;
        setFieldBorder(document.getElementById('pwd-input'), false);
        document.getElementById('pwd-strength').classList.remove('hidden');
    }

    // Password empty check
    if (pwdVal.length === 0) {
        blocked = true;
        setFieldBorder(document.getElementById('pwd-input'), false);
    }

    if (blocked) {
        e.preventDefault();
        // Scroll to first red field
        const firstError = document.querySelector('[style*="border-color: rgb(248, 113, 113)"], [style*="border-color:#f87171"]');
        if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }
});

// ── Date of Birth validation ──
function checkDob(val) {
    const msg = document.getElementById('dob-msg');
    if (!val) { msg.classList.add('hidden'); return; }

    const dob   = new Date(val);
    const today = new Date();

    let age = today.getFullYear() - dob.getFullYear();
    const m = today.getMonth() - dob.getMonth();
    if (m < 0 || (m === 0 && today.getDate() < dob.getDate())) age--;

    msg.classList.remove('hidden');

    const dobValid = age >= 18;
    if (!dobValid) {
        msg.textContent = '✗ You must be at least 18 years old to register';
        msg.style.color = '#dc2626';
    } else {
        msg.textContent = '✓ Valid date of birth (Age: ' + age + ')';
        msg.style.color = '#16a34a';
    }
    setFieldBorder(document.getElementById('dob-input'), dobValid);
}
</script>
@endsection
