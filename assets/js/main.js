/**
 * FEMORA - Shared JavaScript Helpers (assets/js/main.js)
 */

document.addEventListener('DOMContentLoaded', () => {
    // Enable Bootstrap client-side validation styling on forms with .needs-validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
});
