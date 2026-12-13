const form = document.querySelector('.auth-form');

if (form) {
    // Pozostaw natywną walidację, gdy JavaScript jest wyłączony.
    form.noValidate = true;
    const { pass, pass2, avatar } = form.elements;

    function validateRegistration() {
        if (!pass2) return;

        pass2.setCustomValidity(pass2.value && pass.value !== pass2.value
            ? 'Hasła muszą być identyczne.' : '');
        avatar.setCustomValidity(avatar.files[0]?.size > 2 * 1024 * 1024
            ? 'Awatar może mieć maksymalnie 2 MB.' : '');
    }

    form.addEventListener('input', validateRegistration);
    form.addEventListener('submit', event => {
        validateRegistration();
        if (!form.checkValidity()) {
            event.preventDefault();
            form.querySelector(':invalid')?.focus();
        }
        form.classList.add('was-validated');
    });
}
