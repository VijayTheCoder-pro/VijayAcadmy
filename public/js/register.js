
document.addEventListener('DOMContentLoaded', function () {
    loadNavbar();
    loadFooter();

    const form = document.getElementById('register-form');
    const registerButton = document.getElementById('register-button');
    if (!form || !registerButton) return;

    registerButton.addEventListener('click', function () {
        if (!form.checkValidity()) {
            form.classList.add('was-validated');
            return;
        }

        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('confirm-password');
        if (password && confirmPassword && password.value !== confirmPassword.value) {
            confirmPassword.setCustomValidity('Passwords do not match.');
            form.classList.add('was-validated');
            confirmPassword.reportValidity();
            return;
        }

        if (confirmPassword) {
            confirmPassword.setCustomValidity('');
        }

        alert('Registration data looks good! You can now wire this into your backend or sign-up flow.');
    });
});
