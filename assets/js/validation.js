// Client-side validation for the Login and Registration forms.
// PHP validates everything again on the server, so this is only for instant feedback.

(function () {
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const namePattern = /^[\p{L} .'-]+$/u;

    const passwordChecks = {
        length: (v) => v.length >= 8,
        upper: (v) => /[A-Z]/.test(v),
        lower: (v) => /[a-z]/.test(v),
        number: (v) => /[0-9]/.test(v),
        special: (v) => /[^A-Za-z0-9]/.test(v),
    };

    function setError(input, message) {
        const field = input.closest('.field');
        field.querySelector('.error-text').textContent = message || '';
        field.classList.toggle('has-error', !!message);
        field.classList.toggle('is-valid', !message && input.value !== '');
        return !message;
    }

    const rules = {
        name(v) {
            v = v.trim();
            if (!v) return 'Full name is required.';
            if (v.length < 2 || v.length > 50) return 'Full name must be 2 to 50 characters.';
            if (!namePattern.test(v)) return 'Full name can only contain letters, spaces, dots, apostrophes and hyphens.';
            return '';
        },
        email(v) {
            v = v.trim();
            if (!v) return 'Email address is required.';
            if (!emailPattern.test(v)) return 'Please enter a valid email address (e.g. name@example.com).';
            return '';
        },
        newPassword(v) {
            if (!v) return 'Password is required.';
            const missing = [];
            if (!passwordChecks.length(v)) missing.push('at least 8 characters');
            if (!passwordChecks.upper(v)) missing.push('one uppercase letter');
            if (!passwordChecks.lower(v)) missing.push('one lowercase letter');
            if (!passwordChecks.number(v)) missing.push('one number');
            if (!passwordChecks.special(v)) missing.push('one special character');
            return missing.length ? 'Password needs ' + missing.join(', ') + '.' : '';
        },
        loginPassword(v) {
            return v ? '' : 'Password is required.';
        },
    };

    // Show / hide password buttons
    document.querySelectorAll('.toggle-pass').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = btn.previousElementSibling;
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.textContent = show ? 'Hide' : 'Show';
            btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
        });
    });

    // ----- Registration -----
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        const name = registerForm.querySelector('#name');
        const email = registerForm.querySelector('#email');
        const password = registerForm.querySelector('#password');
        const confirm = registerForm.querySelector('#confirm_password');
        const ruleItems = registerForm.querySelectorAll('#passwordRules li');

        const checkConfirm = () => {
            if (!confirm.value) return setError(confirm, 'Please confirm your password.');
            if (confirm.value !== password.value) return setError(confirm, 'Passwords do not match.');
            return setError(confirm, '');
        };

        password.addEventListener('input', () => {
            ruleItems.forEach((li) => {
                li.classList.toggle('ok', passwordChecks[li.dataset.rule](password.value));
            });
            if (confirm.value) checkConfirm();
        });

        name.addEventListener('blur', () => setError(name, rules.name(name.value)));
        email.addEventListener('blur', () => setError(email, rules.email(email.value)));
        password.addEventListener('blur', () => setError(password, rules.newPassword(password.value)));
        confirm.addEventListener('input', checkConfirm);

        registerForm.addEventListener('submit', (event) => {
            const results = [
                setError(name, rules.name(name.value)),
                setError(email, rules.email(email.value)),
                setError(password, rules.newPassword(password.value)),
                checkConfirm(),
            ];
            if (results.includes(false)) {
                event.preventDefault();
                registerForm.querySelector('.has-error input').focus();
            }
        });
    }

    // ----- Login -----
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        const email = loginForm.querySelector('#email');
        const password = loginForm.querySelector('#password');

        email.addEventListener('blur', () => setError(email, rules.email(email.value)));

        loginForm.addEventListener('submit', (event) => {
            const results = [
                setError(email, rules.email(email.value)),
                setError(password, rules.loginPassword(password.value)),
            ];
            if (results.includes(false)) {
                event.preventDefault();
                loginForm.querySelector('.has-error input').focus();
            }
        });
    }
})();
