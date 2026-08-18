document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('contactForm');
    const messageInput = document.getElementById('message');
    const charCount = document.getElementById('charCount');

    if (!form || !messageInput || !charCount) {
        return;
    }

    // Character counter for message
    messageInput.addEventListener('input', function() {
        const currentLength = this.value.length;
        const maxLength = 500;

        charCount.textContent = currentLength;

        if (currentLength > maxLength) {
            this.value = this.value.substring(0, maxLength);
            charCount.textContent = maxLength;
        }

        if (currentLength > 450) {
            charCount.classList.remove('char-normal');
            charCount.classList.add('char-warning');
        } else {
            charCount.classList.remove('char-warning');
            charCount.classList.add('char-normal');
        }
    });

    // Only block invalid front-end validation; allow valid form submission to continue normally.
    form.addEventListener('submit', function(e) {
        const fullName = document.getElementById('fullName').value.trim();
        const email = document.getElementById('email').value.trim();
        const subject = document.getElementById('subject').value;
        const message = messageInput.value.trim();

        if (!fullName || !email || !subject || !message) {
            e.preventDefault();
            alert('Please fill in all required fields.');
            return;
        }

        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            e.preventDefault();
            alert('Please enter a valid email address.');
            return;
        }
    });

    // Input focus effects
    const inputs = form.querySelectorAll('.form-control, .form-select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.closest('.input-group').classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.closest('.input-group').classList.remove('focused');
        });
    });
});