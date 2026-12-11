document.addEventListener('DOMContentLoaded', () => {
    // Responsive navigation menu (DOM click event).
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.main-nav');
    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const open = nav.classList.toggle('nav-open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    // Client-side validation for all project forms.
    document.querySelectorAll('form.validate-form').forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
            const password = form.querySelector('[name="password"]');
            const confirm = form.querySelector('[name="confirm_password"]');
            if (password && confirm && password.value !== confirm.value) {
                event.preventDefault();
                confirm.setCustomValidity('Passwords do not match.');
                confirm.reportValidity();
            } else if (confirm) {
                confirm.setCustomValidity('');
            }
        });
        const confirm = form.querySelector('[name="confirm_password"]');
        if (confirm) confirm.addEventListener('input', () => confirm.setCustomValidity(''));
    });

    // Copy coupon code using a button click event.
    document.querySelectorAll('[data-copy]').forEach(button => {
        button.addEventListener('click', async () => {
            const target = document.querySelector(button.dataset.copy);
            if (!target) return;
            const value = target.textContent.trim();
            try {
                await navigator.clipboard.writeText(value);
                const old = button.textContent;
                button.textContent = 'Copied!';
                setTimeout(() => button.textContent = old, 1600);
            } catch (error) {
                window.prompt('Copy this coupon code:', value);
            }
        });
    });

    // Confirmation event for delete forms.
    document.querySelectorAll('form[data-confirm]').forEach(form => {
        form.addEventListener('submit', event => {
            if (!window.confirm(form.dataset.confirm)) event.preventDefault();
        });
    });
});
