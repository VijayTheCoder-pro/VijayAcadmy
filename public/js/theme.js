const html = document.documentElement;
const savedTheme = localStorage.getItem('vijayacademy-theme') || 'light';

// Agar is page pe admin navbar hai, to ye admin panel hai —
// admin panel me hamesha dark rahega, koi toggle nahi.
const isAdminPage = !!document.getElementById('admin-navbar');

function applyTheme(theme) {
    html.setAttribute('data-bs-theme', theme);

    // Admin pages ka theme localStorage me save nahi karna —
    // warna public site pe bhi dark force ho jayega (dono ek hi key share karte hain).
    if (!isAdminPage) {
        localStorage.setItem('vijayacademy-theme', theme);
    }

    const themeBtn = document.getElementById('theme-toggle-btn');
    if (themeBtn) {
        themeBtn.textContent = theme === 'dark' ? '☀️ Light' : '🌙 Dark';
        themeBtn.classList.toggle('btn-outline-light', theme === 'dark');
        themeBtn.classList.toggle('btn-outline-secondary', theme === 'light');
    }
}

function initThemeButton() {
    // Admin panel me toggle hi nahi chahiye — button dhoondo hi mat.
    if (isAdminPage) return true;

    const themeBtn = document.getElementById('theme-toggle-btn');
    if (!themeBtn) return false;
    themeBtn.addEventListener('click', function () {
        const nextTheme = html.getAttribute('data-bs-theme') === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);
    });
    applyTheme(html.getAttribute('data-bs-theme') || savedTheme);
    return true;
}

function setActiveNavbarLinks() {
    const currentPage = window.location.pathname.split('/').pop() || 'index.html';
    const normalizedCurrent = currentPage === '' ? 'index.html' : currentPage;
    const links = document.querySelectorAll('.navbar-nav a.nav-link');
    if (!links.length) return false;
    const profilePages = ['dashboard.html', 'your-courses.html', 'settings.html', 'profile.html'];
    const profileToggle = document.querySelector('.navbar-nav .nav-link.dropdown-toggle');
    links.forEach(link => {
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('javascript:')) return;
        const linkPage = href.split('#')[0].split('?')[0].split('/').pop() || 'index.html';
        if (linkPage === normalizedCurrent) {
            link.classList.add('active');
            link.setAttribute('aria-current', 'page');
        } else {
            link.classList.remove('active');
            if (link.getAttribute('aria-current') === 'page') {
                link.removeAttribute('aria-current');
            }
        }
    });

    if (profileToggle) {
        if (profilePages.includes(normalizedCurrent)) {
            profileToggle.classList.add('active');
            profileToggle.setAttribute('aria-current', 'page');
        } else {
            profileToggle.classList.remove('active');
            if (profileToggle.getAttribute('aria-current') === 'page') {
                profileToggle.removeAttribute('aria-current');
            }
        }
    }
    return true;
}

// Admin page ho to seedha dark, warna jo localStorage me saved hai wahi.
applyTheme(isAdminPage ? 'dark' : savedTheme);

document.addEventListener('DOMContentLoaded', function () {
    if (!initThemeButton()) {
        const poll = setInterval(function () {
            if (initThemeButton()) {
                clearInterval(poll);
            }
        }, 100);
        setTimeout(function () {
            clearInterval(poll);
        }, 2000);
    }

    const navbarPoll = setInterval(function () {
        if (setActiveNavbarLinks()) {
            clearInterval(navbarPoll);
        }
    }, 100);
    setTimeout(function () {
        clearInterval(navbarPoll);
    }, 2000);
});