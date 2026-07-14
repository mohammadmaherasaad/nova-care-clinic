{{-- Change Password Button --}}
<button type="button" onclick="openPwdModal()"
        style="display:inline-flex;align-items:center;gap:0.45rem;padding:0.55rem 1.1rem;background:linear-gradient(135deg,#dc2626,#ef4444);color:white;font-size:0.875rem;font-weight:600;border-radius:0.75rem;border:none;cursor:pointer;box-shadow:0 4px 12px -2px rgba(220,38,38,0.4);transition:opacity 0.15s;"
        onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
    <svg style="width:0.9rem;height:0.9rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/>
    </svg>
    Change Password
</button>

{{-- Pending Badge (shown after staging, hidden by default) --}}
<span id="pwd-pending-badge"
      style="display:none;align-items:center;gap:0.4rem;padding:0.35rem 0.75rem;background:#fef9c3;border:1px solid #fde047;color:#854d0e;font-size:0.78rem;font-weight:600;border-radius:0.5rem;">
    🔒 New password ready — click Save Changes
    <button type="button" onclick="clearPendingPassword()"
            style="background:none;border:none;cursor:pointer;color:#854d0e;font-size:1rem;line-height:1;padding:0;margin-left:0.2rem;"
            title="Cancel password change">×</button>
</span>

{{-- ═══════════════════════════════════ MODAL ═══════════════════════════════════ --}}
<div id="pwdModalWrap"
     style="display:{{ $errors->has('current_password') || $errors->has('password') ? 'flex' : 'none' }};position:fixed;inset:0;z-index:9999;align-items:center;justify-content:center;min-height:100%;padding:1.5rem;">

    {{-- Backdrop --}}
    <div onclick="closePwdModal()"
         style="position:fixed;inset:0;background:rgba(15,23,42,0.72);backdrop-filter:blur(5px);"></div>

    {{-- Card --}}
    <div style="position:relative;z-index:10;width:100%;max-width:30rem;background:white;border-radius:1.75rem;box-shadow:0 30px 70px -10px rgba(0,0,0,0.4);overflow:hidden;">

        {{-- Top accent bar --}}
        <div style="height:5px;background:linear-gradient(to right,#dc2626,#f87171);"></div>

        {{-- Header --}}
        <div style="padding:1.5rem 1.75rem 1.25rem;display:flex;align-items:center;justify-content:space-between;">
            <div style="display:flex;align-items:center;gap:0.875rem;">
                <div style="width:2.75rem;height:2.75rem;background:#fef2f2;border-radius:0.75rem;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                    <svg style="width:1.35rem;height:1.35rem;color:#dc2626;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>
                <div>
                    <h3 style="font-size:1.1rem;font-weight:700;color:#111827;margin:0;">Change Password</h3>
                    <p style="font-size:0.82rem;color:#6b7280;margin:0.1rem 0 0;">Enter your current password to continue</p>
                </div>
            </div>
            <button type="button" onclick="closePwdModal()"
                    style="color:#9ca3af;cursor:pointer;background:none;border:none;padding:0.25rem;"
                    onmouseover="this.style.color='#374151'" onmouseout="this.style.color='#9ca3af'">
                <svg style="width:1.25rem;height:1.25rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Body --}}
        <div style="padding:0 1.75rem 1.75rem;">

            {{-- Server errors --}}
            @if(session('password_success'))
            <div style="display:flex;align-items:center;gap:0.5rem;padding:0.7rem 1rem;background:#f0fdf4;border:1px solid #bbf7d0;color:#15803d;border-radius:0.875rem;font-size:0.85rem;margin-bottom:1rem;">
                <svg style="width:1rem;height:1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                {{ session('password_success') }}
            </div>
            @endif

            {{-- Trick browser: hidden fake fields to prevent autofill on real inputs --}}
            <div style="display:none;" aria-hidden="true">
                <input type="text" name="fake_user" tabindex="-1" autocomplete="username">
                <input type="password" name="fake_pass" tabindex="-1" autocomplete="current-password">
            </div>

            {{-- Current Password --}}
            <div style="margin-bottom:0.875rem;">
                <label style="display:block;font-size:0.8rem;font-weight:600;color:#374151;margin-bottom:0.3rem;">Current Password</label>
                <div style="position:relative;">
                    <input type="password" id="cur-pwd"
                           autocomplete="off" readonly
                           onfocus="this.removeAttribute('readonly')"
                           style="width:100%;padding:0.6rem 2.5rem 0.6rem 0.875rem;border:1.5px solid {{ $errors->has('current_password') ? '#f87171' : '#e5e7eb' }};border-radius:0.75rem;font-size:0.88rem;outline:none;box-sizing:border-box;"
                           placeholder="Enter your current password">
                    <button type="button" onclick="pwdToggle('cur-pwd','eye-cur')"
                            style="position:absolute;right:0.6rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.2rem;color:#9ca3af;"
                            onmouseover="this.style.color='#374151'" onmouseout="this.style.color='#9ca3af'" title="Show/hide password">
                        <svg id="eye-cur" style="width:1.1rem;height:1.1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <p id="cur-pwd-err" style="font-size:0.78rem;color:#dc2626;margin-top:0.25rem;display:{{ $errors->has('current_password') ? 'block' : 'none' }};">
                    @error('current_password'){{ $message }}@enderror
                </p>
            </div>

            {{-- New Password --}}
            <div style="margin-bottom:0.875rem;">
                <label style="display:block;font-size:0.8rem;font-weight:600;color:#374151;margin-bottom:0.3rem;">New Password</label>
                <div style="position:relative;">
                    <input type="password" id="new-pwd" autocomplete="new-password"
                           style="width:100%;padding:0.6rem 2.5rem 0.6rem 0.875rem;border:1.5px solid {{ $errors->has('password') ? '#f87171' : '#e5e7eb' }};border-radius:0.75rem;font-size:0.88rem;outline:none;box-sizing:border-box;"
                           placeholder="Min. 8 characters" oninput="pwdCheckNew(this.value)">
                    <button type="button" onclick="pwdToggle('new-pwd','eye-new')"
                            style="position:absolute;right:0.6rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.2rem;color:#9ca3af;"
                            onmouseover="this.style.color='#374151'" onmouseout="this.style.color='#9ca3af'" title="Show/hide password">
                        <svg id="eye-new" style="width:1.1rem;height:1.1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <p id="new-pwd-err" style="font-size:0.78rem;color:#dc2626;margin-top:0.25rem;display:{{ $errors->has('password') ? 'block' : 'none' }};">
                    @error('password'){{ $message }}@enderror
                </p>

                {{-- Strength box --}}
                <div id="pwd-strength-box" style="display:none;margin-top:0.5rem;padding:0.7rem;background:#f9fafb;border:1px solid #f3f4f6;border-radius:0.75rem;">
                    <div style="display:flex;align-items:center;gap:0.4rem;margin-bottom:0.4rem;">
                        <span id="r-length-icon" style="font-size:0.85rem;color:#9ca3af;">○</span>
                        <span id="r-length-text" style="font-size:0.78rem;color:#6b7280;">8 characters minimum</span>
                    </div>
                    <p style="font-size:0.78rem;color:#374151;font-weight:600;margin:0 0 0.35rem;">Must meet two of the following:</p>
                    <div style="padding-left:0.4rem;display:flex;flex-direction:column;gap:0.3rem;">
                        <div style="display:flex;align-items:center;gap:0.4rem;"><span id="r-upper-icon" style="font-size:0.85rem;color:#9ca3af;">○</span><span id="r-upper-text" style="font-size:0.78rem;color:#6b7280;">One uppercase letter</span></div>
                        <div style="display:flex;align-items:center;gap:0.4rem;"><span id="r-lower-icon" style="font-size:0.85rem;color:#9ca3af;">○</span><span id="r-lower-text" style="font-size:0.78rem;color:#6b7280;">One lowercase letter</span></div>
                        <div style="display:flex;align-items:center;gap:0.4rem;"><span id="r-number-icon" style="font-size:0.85rem;color:#9ca3af;">○</span><span id="r-number-text" style="font-size:0.78rem;color:#6b7280;">One number</span></div>
                        <div style="display:flex;align-items:center;gap:0.4rem;"><span id="r-special-icon" style="font-size:0.85rem;color:#9ca3af;">○</span><span id="r-special-text" style="font-size:0.78rem;color:#6b7280;">One special character (e.g. ~!@#$%^&*)</span></div>
                    </div>
                </div>
            </div>

            {{-- Confirm Password --}}
            <div style="margin-bottom:1.25rem;">
                <label style="display:block;font-size:0.8rem;font-weight:600;color:#374151;margin-bottom:0.3rem;">Confirm New Password</label>
                <div style="position:relative;">
                    <input type="password" id="new-pwd-confirm" autocomplete="new-password"
                           style="width:100%;padding:0.6rem 2.5rem 0.6rem 0.875rem;border:1.5px solid #e5e7eb;border-radius:0.75rem;font-size:0.88rem;outline:none;box-sizing:border-box;"
                           placeholder="Repeat new password" oninput="pwdCheckMatch()">
                    <button type="button" onclick="pwdToggle('new-pwd-confirm','eye-conf')"
                            style="position:absolute;right:0.6rem;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;padding:0.2rem;color:#9ca3af;"
                            onmouseover="this.style.color='#374151'" onmouseout="this.style.color='#9ca3af'" title="Show/hide password">
                        <svg id="eye-conf" style="width:1.1rem;height:1.1rem;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
                <p id="pwd-match-msg" style="font-size:0.78rem;margin-top:0.25rem;display:none;"></p>
            </div>

            {{-- Actions --}}
            <div style="display:flex;gap:0.75rem;">
                <button type="button" onclick="confirmPasswordChange()"
                        style="flex:1;padding:0.68rem 1rem;background:linear-gradient(135deg,#dc2626,#ef4444);color:white;font-weight:600;font-size:0.88rem;border:none;border-radius:0.875rem;cursor:pointer;box-shadow:0 4px 12px -2px rgba(220,38,38,0.35);"
                        onmouseover="this.style.opacity='0.88'" onmouseout="this.style.opacity='1'">
                    Confirm Change
                </button>
                <button type="button" onclick="closePwdModal()"
                        style="flex:1;padding:0.68rem 1rem;background:white;color:#374151;font-weight:600;font-size:0.88rem;border:1.5px solid #e5e7eb;border-radius:0.875rem;cursor:pointer;"
                        onmouseover="this.style.background='#f9fafb'" onmouseout="this.style.background='white'">
                    Cancel
                </button>
            </div>
        </div>
    </div>
</div>

<script>
function openPwdModal()  { document.getElementById('pwdModalWrap').style.display = 'flex'; }
function closePwdModal() { document.getElementById('pwdModalWrap').style.display = 'none'; }

function pwdToggle(inputId, iconId) {
    const input = document.getElementById(inputId);
    const icon  = document.getElementById(iconId);
    const show  = input.type === 'password';
    input.type  = show ? 'text' : 'password';
    // Eye-open vs eye-slash paths
    icon.innerHTML = show
        ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.542 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>'
        : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>';
}

document.addEventListener('keydown', e => { if (e.key === 'Escape') closePwdModal(); });

function confirmPasswordChange() {
    const curPwd  = document.getElementById('cur-pwd').value.trim();
    const newPwd  = document.getElementById('new-pwd').value;
    const confPwd = document.getElementById('new-pwd-confirm').value;
    const curErr  = document.getElementById('cur-pwd-err');
    const newErr  = document.getElementById('new-pwd-err');
    const matchMsg = document.getElementById('pwd-match-msg');

    let valid = true;
    curErr.style.display = 'none'; newErr.style.display = 'none';

    if (!curPwd) { curErr.textContent = 'Current password is required.'; curErr.style.display = 'block'; valid = false; }
    if (newPwd.length < 8) { newErr.textContent = 'Password must be at least 8 characters.'; newErr.style.display = 'block'; valid = false; }
    if (newPwd !== confPwd) { matchMsg.textContent = '✗ Passwords do not match'; matchMsg.style.color = '#dc2626'; matchMsg.style.display = 'block'; valid = false; }
    if (!valid) return;

    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        // Stage: set hidden fields, show badge, close modal
        pwdSetHidden(profileForm, 'current_password', curPwd);
        pwdSetHidden(profileForm, 'password', newPwd);
        pwdSetHidden(profileForm, 'password_confirmation', confPwd);

        const badge = document.getElementById('pwd-pending-badge');
        if (badge) badge.style.display = 'inline-flex';

        closePwdModal();
    } else {
        // No profile form — submit directly
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("password.change") }}';
        form.style.display = 'none';
        pwdAddInput(form, '_token', '{{ csrf_token() }}');
        pwdAddInput(form, 'current_password', curPwd);
        pwdAddInput(form, 'password', newPwd);
        pwdAddInput(form, 'password_confirmation', confPwd);
        document.body.appendChild(form);
        form.submit();
    }
}

function clearPendingPassword() {
    const profileForm = document.getElementById('profileForm');
    if (profileForm) {
        ['current_password','password','password_confirmation'].forEach(n => {
            const el = profileForm.querySelector('input[name="' + n + '"]');
            if (el) el.value = '';
        });
    }
    const badge = document.getElementById('pwd-pending-badge');
    if (badge) badge.style.display = 'none';
    document.getElementById('cur-pwd').value = '';
    document.getElementById('new-pwd').value = '';
    document.getElementById('new-pwd-confirm').value = '';
    document.getElementById('pwd-strength-box').style.display = 'none';
}

function pwdSetHidden(form, name, value) {
    let el = form.querySelector('input[name="' + name + '"]');
    if (!el) { el = document.createElement('input'); el.type = 'hidden'; el.name = name; form.appendChild(el); }
    el.value = value;
}
function pwdAddInput(form, name, value) {
    const el = document.createElement('input'); el.type = 'hidden'; el.name = name; el.value = value; form.appendChild(el);
}

function pwdSetReq(id, met) {
    const icon = document.getElementById('r-' + id + '-icon');
    const text = document.getElementById('r-' + id + '-text');
    icon.textContent = met ? '✓' : '○'; icon.style.color = met ? '#16a34a' : '#9ca3af'; icon.style.fontWeight = met ? '700' : '400';
    text.style.color = met ? '#16a34a' : '#6b7280';
}
function pwdCheckNew(val) {
    const box = document.getElementById('pwd-strength-box');
    if (!val.length) { box.style.display = 'none'; return; }
    box.style.display = 'block';
    pwdSetReq('length', val.length >= 8);
    pwdSetReq('upper',  /[A-Z]/.test(val));
    pwdSetReq('lower',  /[a-z]/.test(val));
    pwdSetReq('number', /[0-9]/.test(val));
    pwdSetReq('special',/[~!@#$%^&*()\-_=+\[\]{};:'",.<>/?\\|]/.test(val));
    pwdCheckMatch();
}
function pwdCheckMatch() {
    const pwd = document.getElementById('new-pwd').value;
    const conf = document.getElementById('new-pwd-confirm').value;
    const msg = document.getElementById('pwd-match-msg');
    if (!conf.length) { msg.style.display = 'none'; return; }
    msg.style.display = 'block';
    msg.textContent = pwd === conf ? '✓ Passwords match' : '✗ Passwords do not match';
    msg.style.color  = pwd === conf ? '#16a34a' : '#dc2626';
}
</script>
