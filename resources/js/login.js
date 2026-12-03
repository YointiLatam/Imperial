import './public-site';
const password = document.querySelector('#password');
const toggle = document.querySelector('#password-toggle');
const form = document.querySelector('#login-form');
const email = document.querySelector('#email');
toggle.addEventListener('click', () => {
    const show = password.type === 'password';
    password.type = show ? 'text' : 'password';
    toggle.setAttribute('aria-pressed', String(show));
    toggle.setAttribute('aria-label', show ? 'Ocultar contraseña' : 'Mostrar contraseña');
});
function validate(input) {
    let message = '';
    if (input === email) {
        if (!email.value.trim()) message = 'Ingresa tu correo electrónico.';
        else if (email.validity.typeMismatch || email.value.length > 254) message = 'Ingresa un correo electrónico válido.';
    } else if (!password.value) message = 'Ingresa tu contraseña.';
    document.querySelector('#' + input.id + '-error').textContent = message;
    input.setAttribute('aria-invalid', String(Boolean(message)));
    return !message;
}
for (const input of [email, password]) {
    input.addEventListener('input', () => validate(input));
    input.addEventListener('blur', () => validate(input));
}
form.addEventListener('submit', event => {
    const valid = [email, password].map(validate).every(Boolean);
    if (!valid) {
        event.preventDefault();
        form.querySelector('[aria-invalid="true"]').focus();
        return;
    }
    try { sessionStorage.setItem('imperial-admin-menu-open', 'false'); } catch {}
});
