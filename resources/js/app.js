// ── Shared border helper ──
function setFieldBorderGlobal(el, valid) {
    if (!el) return;
    el.style.borderColor = valid ? '' : '#f87171';
    el.style.boxShadow   = valid ? '' : '0 0 0 1px #f87171';
}

// ── Auto phone validation for every phone field site-wide ──
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[name*="phone"]').forEach(input => {
        // Skip the register page phone input (handled by its own inline script)
        if (input.id === 'phone-input') return;

        input.maxLength   = 10;
        input.inputMode   = 'numeric';

        // Build feedback box
        const box = document.createElement('div');
        box.className = 'mt-2 p-3 rounded-xl border border-gray-100 hidden';
        box.style.background = '#f9fafb';
        box.innerHTML = `
            <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px">
                <span class="ph-prefix-icon" style="font-size:.85rem;line-height:1">○</span>
                <span class="ph-prefix-text" style="font-size:.75rem;color:#6b7280">Must start with 077, 078, or 079</span>
            </div>
            <div style="display:flex;align-items:center;gap:8px">
                <span class="ph-length-icon" style="font-size:.85rem;line-height:1">○</span>
                <span class="ph-length-text" style="font-size:.75rem;color:#6b7280">Exactly 10 digits</span>
            </div>`;
        input.parentNode.insertBefore(box, input.nextSibling);

        function markReq(iconSel, textSel, met) {
            const icon = box.querySelector(iconSel);
            const text = box.querySelector(textSel);
            if (met) {
                icon.textContent = '✓'; icon.style.color = '#16a34a'; icon.style.fontWeight = '700';
                text.style.color = '#16a34a';
            } else {
                icon.textContent = '○'; icon.style.color = '#9ca3af'; icon.style.fontWeight = '400';
                text.style.color = '#6b7280';
            }
        }

        input.addEventListener('input', () => {
            input.value = input.value.replace(/[^0-9]/g, '');
            const val = input.value;

            if (!val) {
                box.classList.add('hidden');
                setFieldBorderGlobal(input, true);
                return;
            }
            box.classList.remove('hidden');

            const validPrefix = /^07[789]/.test(val);
            const validLength = val.length === 10;

            markReq('.ph-prefix-icon', '.ph-prefix-text', validPrefix);
            markReq('.ph-length-icon', '.ph-length-text', validLength);
            setFieldBorderGlobal(input, validPrefix && validLength);
        });
    });
});

// ── Auto password toggle for every password field site-wide ──
document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input[type="password"]').forEach(input => {
        // Skip honeypot / hidden fields
        if (input.tabIndex === -1 || input.type !== 'password') return;

        // Wrap input in a relative container
        const wrapper = document.createElement('div');
        wrapper.className = 'relative';
        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        // Push text away from the eye button
        input.style.paddingRight = '2.75rem';

        // Build toggle button
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.setAttribute('tabindex', '-1');
        btn.className =
            'absolute inset-y-0 right-0 flex items-center px-3 ' +
            'text-gray-400 hover:text-gray-600 transition-colors focus:outline-none';
        btn.setAttribute('aria-label', 'Toggle password visibility');

        btn.innerHTML = `
            <svg class="eye-open w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M2.458 12C3.732 7.943 7.523 5 12 5
                       c4.478 0 8.268 2.943 9.542 7
                       -1.274 4.057-5.064 7-9.542 7
                       -4.477 0-8.268-2.943-9.542-7z"/>
            </svg>
            <svg class="eye-closed w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M13.875 18.825A10.05 10.05 0 0112 19
                       c-4.478 0-8.268-2.943-9.543-7
                       a9.97 9.97 0 011.563-3.029
                       m5.858.908a3 3 0 114.243 4.243
                       M9.878 9.878l4.242 4.242
                       M9.88 9.88l-3.29-3.29
                       m7.532 7.532l3.29 3.29
                       M3 3l3.59 3.59
                       m0 0A9.953 9.953 0 0112 5
                       c4.478 0 8.268 2.943 9.543 7
                       a10.025 10.025 0 01-4.132 5.411
                       m0 0L21 21"/>
            </svg>`;

        btn.addEventListener('click', () => {
            const showing = input.type === 'text';
            input.type = showing ? 'password' : 'text';
            btn.querySelector('.eye-open').classList.toggle('hidden', !showing);
            btn.querySelector('.eye-closed').classList.toggle('hidden', showing);
        });

        wrapper.appendChild(btn);
    });
});
