// assets/js/app.js — Prime Estates client-side utilities

document.addEventListener('DOMContentLoaded', () => {

    // ── Sidebar Toggle (admin) ──────────────────────────────────────────
    const sidebarToggle = document.getElementById('sidebar-toggle');
    const sidebar       = document.querySelector('.sidebar');

    if (sidebarToggle && sidebar) {
        sidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            if (window.innerWidth <= 768) {
                sidebar.classList.toggle('mobile-open');
            } else {
                sidebar.classList.toggle('collapsed');
                localStorage.setItem('sidebarCollapsed', sidebar.classList.contains('collapsed'));
            }
        });

        // Restore last state
        if (window.innerWidth > 768 && localStorage.getItem('sidebarCollapsed') === 'true') {
            sidebar.classList.add('collapsed');
        }

        // Close sidebar on click outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth <= 768 && sidebar.classList.contains('mobile-open')) {
                if (!sidebar.contains(e.target) && !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('mobile-open');
                }
            }
        });
    }

    // ── Mobile Navigation Toggle (public) ──────────────────────────────
    const mobileToggle = document.getElementById('mobile-nav-toggle');
    const navLinks     = document.querySelector('.nav-links');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('open');
            const icon = mobileToggle.querySelector('i');
            icon.classList.toggle('fa-bars');
            icon.classList.toggle('fa-times');
        });

        // Close menu when a nav link is clicked
        navLinks.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', () => {
                navLinks.classList.remove('open');
            });
        });
    }

    // ── Auto-dismiss alerts ─────────────────────────────────────────────
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity    = '0';
            setTimeout(() => alert.remove(), 500);
        }, 5000);
    });

    // ── Generic API Fetch Wrapper ───────────────────────────────────────
    window.apiCall = async (url, method = 'GET', data = null) => {
        const options = {
            method,
            headers: { 'Content-Type': 'application/json' },
        };

        if (data && method !== 'GET') {
            options.body = JSON.stringify(data);
        }

        try {
            const response = await fetch(url, options);
            return await response.json();
        } catch (error) {
            console.error('API Call Error:', error);
            return { success: false, message: 'Network error. Please check your connection.' };
        }
    };

    // ── Client-side Form Validation ─────────────────────────────────────
    document.querySelectorAll('.validate-form').forEach(form => {
        form.addEventListener('submit', (e) => {
            let isValid = true;

            form.querySelectorAll('[required]').forEach(input => {
                // Remove old errors first
                const existing = input.parentElement.querySelector('.field-error');
                if (existing) existing.remove();
                input.classList.remove('is-invalid');

                if (!input.value.trim()) {
                    isValid = false;
                    input.classList.add('is-invalid');
                    const msg = document.createElement('div');
                    msg.className   = 'field-error invalid-feedback';
                    msg.textContent = 'This field is required.';
                    input.parentElement.appendChild(msg);
                }

                // Email validation
                if (input.type === 'email' && input.value.trim()) {
                    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                    if (!emailPattern.test(input.value.trim())) {
                        isValid = false;
                        input.classList.add('is-invalid');
                        const msg = document.createElement('div');
                        msg.className   = 'field-error invalid-feedback';
                        msg.textContent = 'Please enter a valid email address.';
                        input.parentElement.appendChild(msg);
                    }
                }
            });

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error
                const firstError = form.querySelector('.is-invalid');
                if (firstError) firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        });
    });

    // ── Smooth Scroll for anchor links ──────────────────────────────────
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });
});
