import * as bootstrap from 'bootstrap';
import axios from 'axios';

window.bootstrap = bootstrap;
window.axios = axios;
window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

const csrfMeta = document.querySelector('meta[name="csrf-token"]');
if (csrfMeta) {
    window.axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfMeta.getAttribute('content');
}

document.addEventListener('DOMContentLoaded', () => {
    // Enable Bootstrap tooltips where present
    document.querySelectorAll('[data-bs-toggle="tooltip"]').forEach((el) => {
        new bootstrap.Tooltip(el);
    });

    // Confirmation prompt for destructive forms without using window.alert
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Quantity stepper controls (+/- buttons)
    document.querySelectorAll('[data-qty-control]').forEach((wrapper) => {
        const input = wrapper.querySelector('input[type="number"]');
        if (!input) return;

        wrapper.querySelectorAll('button[data-qty-step]').forEach((btn) => {
            btn.addEventListener('click', () => {
                const step = parseInt(btn.getAttribute('data-qty-step') || '0', 10);
                const min = parseInt(input.getAttribute('min') || '1', 10);
                const max = parseInt(input.getAttribute('max') || '24', 10);
                const current = parseInt(input.value || String(min), 10);
                const next = Math.max(min, Math.min(max, current + step));
                input.value = String(next);
            });
        });
    });

    // Gallery thumbnail switcher on product detail page
    const heroImage = document.getElementById('product-main-image');
    if (heroImage) {
        document.querySelectorAll('[data-gallery-src]').forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const src = thumb.getAttribute('data-gallery-src');
                if (!src) return;
                heroImage.setAttribute('src', src);
                document.querySelectorAll('[data-gallery-src]').forEach((el) => {
                    el.classList.remove('border-primary', 'border-2');
                });
                thumb.classList.add('border-primary', 'border-2');
            });
        });
    }

    // Prevent double submit on checkout forms
    document.querySelectorAll('form[data-disable-on-submit]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) {
                submitBtn.setAttribute('disabled', 'disabled');
                const label = submitBtn.getAttribute('data-loading-text');
                if (label) {
                    submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${label}`;
                }
            }
        });
    });
});
