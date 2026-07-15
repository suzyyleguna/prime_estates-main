/**
 * validate.js - Client-side form validation
 */

document.addEventListener('DOMContentLoaded', () => {
    const forms = document.querySelectorAll('.validate-form');

    forms.forEach(form => {
        form.addEventListener('submit', function (event) {
            if (!validateForm(this)) {
                event.preventDefault();
                event.stopPropagation();
            }
        });

        // Add real-time validation
        const inputs = form.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            input.addEventListener('blur', () => validateInput(input));
            input.addEventListener('input', () => {
                if (input.classList.contains('is-invalid')) {
                    validateInput(input);
                }
            });
        });
    });
});

function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input, textarea, select');

    inputs.forEach(input => {
        if (!validateInput(input)) {
            isValid = false;
        }
    });

    return isValid;
}

function validateInput(input) {
    const value = input.value.trim();
    let isValid = true;
    let errorMessage = '';

    // Clear previous error
    clearError(input);

    // Required check
    if (input.hasAttribute('required') && value === '') {
        isValid = false;
        errorMessage = 'This field is required.';
    }

    // Email check
    if (isValid && input.type === 'email' && value !== '') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address.';
        }
    }

    // Password criteria check (only for registration/profile forms, not login form)
    if (isValid && input.type === 'password' && value !== '' && input.form.id !== 'login-form') {
        const hasLength = value.length >= 8;
        const hasUpper = /[A-Z]/.test(value);
        const hasLower = /[a-z]/.test(value);
        const hasNumber = /[0-9]/.test(value);
        const hasSpecial = /[^a-zA-Z0-9\s\.]/.test(value);
        const hasSpaceOrDot = /[\s\.]/.test(value);

        if (!hasLength || !hasUpper || !hasLower || !hasNumber || !hasSpecial || hasSpaceOrDot) {
            isValid = false;
            errorMessage = 'password doesnot meet qualifications';
        }
    }

    // Confirm Password check
    if (isValid && input.name === 'confirm_password') {
        const passwordInput = input.form.querySelector('input[name="new_password"]') || input.form.querySelector('input[name="password"]');
        if (passwordInput && value !== passwordInput.value) {
            isValid = false;
            errorMessage = 'Passwords do not match.';
        }
    }

    if (!isValid) {
        showError(input, errorMessage);
    } else {
        input.classList.remove('is-invalid');
        input.classList.add('is-valid');
    }

    return isValid;
}

function showError(input, message) {
    input.classList.add('is-invalid');
    input.classList.remove('is-valid');

    // Check if error message element exists
    let errorDiv = input.nextElementSibling;
    if (!errorDiv || !errorDiv.classList.contains('invalid-feedback')) {
        errorDiv = document.createElement('div');
        errorDiv.className = 'invalid-feedback';
        errorDiv.style.color = '#dc2626';
        errorDiv.style.fontSize = '0.875rem';
        errorDiv.style.marginTop = '0.25rem';
        input.parentNode.insertBefore(errorDiv, input.nextSibling);
    }

    errorDiv.textContent = message;
}

function clearError(input) {
    input.classList.remove('is-invalid');
    const errorDiv = input.nextElementSibling;
    if (errorDiv && errorDiv.classList.contains('invalid-feedback')) {
        errorDiv.remove();
    }
}
