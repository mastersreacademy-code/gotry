const eyeIcon = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/><path class="password-eye-slash" d="m3 3 18 18"/></svg>';

export function setPasswordVisibility(input, button, visible) {
    input.type = visible ? 'text' : 'password';
    button.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
    button.setAttribute('aria-pressed', String(visible));
    button.classList.toggle('is-visible', visible);
}

export function enhancePassword(input, index = 0) {
    if (input.dataset.passwordEnhanced) return null;
    const doc = input.ownerDocument;
    const wrapper = doc.createElement('div');
    wrapper.className = 'password-control';
    const button = doc.createElement('button');
    button.type = 'button';
    button.className = 'password-visibility-toggle';
    button.innerHTML = eyeIcon;
    if (!input.id) {
        let id = 'password-field-' + index;
        while (doc.getElementById(id)) id += '-toggle';
        input.id = id;
    }
    button.setAttribute('aria-controls', input.id);
    setPasswordVisibility(input, button, false);
    input.before(wrapper);
    wrapper.append(input, button);
    input.dataset.passwordEnhanced = 'true';
    button.addEventListener('click', () => setPasswordVisibility(input, button, input.type === 'password'));
    return {input, button};
}

if (typeof document !== 'undefined') {
    const controls = [...document.querySelectorAll('input[type="password"]')].map(enhancePassword).filter(Boolean);
    window.addEventListener('pagehide', () => controls.forEach(({input, button}) => setPasswordVisibility(input, button, false)));
}
