@extends('layouts.guest')
@section('title', 'Set New Password')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gray-50 p-4">
    <div class="w-full max-w-md">

        {{-- Icon + Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-blue-100 rounded-full mb-5">
                <svg class="w-10 h-10 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
                </svg>
            </div>
            <h1 class="text-2xl font-bold text-gray-900">Set Your New Password</h1>
            <p class="text-gray-500 text-sm mt-2">Your password was reset by an administrator.<br>Please choose a new password to continue.</p>
        </div>

        {{-- Card --}}
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8">

            {{-- User info --}}
            <div class="flex items-center gap-3 mb-6 p-3 bg-gray-50 rounded-xl">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white font-bold text-sm flex-shrink-0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-sm font-semibold text-gray-900 truncate">{{ auth()->user()->name }}</p>
                    <p class="text-xs text-gray-400 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>

            @if($errors->any())
                <div class="mb-5 p-4 bg-red-50 border border-red-200 rounded-xl text-sm text-red-700 space-y-1">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('password.must-change.update') }}" class="space-y-5">
                @csrf
                <div>
                    <label class="form-label">New Password</label>
                    <input type="password" name="password" id="pwd-input" required minlength="8"
                           class="form-input @error('password') border-red-400 @enderror"
                           placeholder="At least 8 characters" autofocus
                           oninput="checkPassword(this.value)">

                    {{-- Strength indicator --}}
                    <div id="pwd-strength" class="mt-3 p-3 bg-gray-50 rounded-xl border border-gray-100 hidden">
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
                <div>
                    <label class="form-label">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="pwd-confirm" required
                           class="form-input" placeholder="Repeat your new password"
                           oninput="checkMatch()">
                    <p id="pwd-match-msg" class="text-xs mt-1 hidden"></p>
                </div>

                <button type="submit"
                        class="w-full flex items-center justify-center gap-2 px-4 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-xl transition-colors text-base">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    Save & Continue
                </button>
            </form>
        </div>

        <p class="text-center text-sm text-gray-400 mt-6">
            Not you?
            <form method="POST" action="{{ route('logout') }}" class="inline">
                @csrf
                <button type="submit" class="text-blue-600 hover:underline font-medium">Sign out</button>
            </form>
        </p>

    </div>
</div>

<script>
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

    setReq('length', hasLength);
    setReq('upper',  hasUpper);
    setReq('lower',  hasLower);
    setReq('number', hasNumber);
    setReq('special', hasSpecial);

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
}
</script>
@endsection
