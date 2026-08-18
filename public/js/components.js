function loadNavbar(type = 'public') {
    const target = document.getElementById('navbar-container');
    if (!target) return;
    if (type === 'student') {
        target.innerHTML = `
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="/">VijayAcadmy</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="/courses">Courses</a></li>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">Profile</a>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
                                <li><a class="dropdown-item" href="/dashboard">Dashboard</a></li>
                                <li><a class="dropdown-item" href="/your-courses">Enrolled Courses</a></li>
                                <li><a class="dropdown-item" href="/settings">Settings</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><button id="theme-toggle-btn" class="btn btn-outline-secondary btn-sm ms-2" type="button">🌙 Dark</button></li>
                        <li class="nav-item"><a class="btn btn-sm btn-outline-secondary ms-lg-3" href="/">Visit Site</a></li>
                    </ul>
                </div>
            </div>
        </nav>`;
    } else {
        target.innerHTML = `
        <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
            <div class="container">
                <a class="navbar-brand fw-bold text-primary" href="/">VijayAcadmy</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item"><a class="nav-link" href="/">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="/courses">Courses</a></li>
                        <li class="nav-item"><a class="nav-link" href="/login">Login</a></li>
                        <li class="nav-item"><a class="nav-link" href="/register">Register</a></li>
                        <li class="nav-item"><a class="nav-link" href="/contact">Contact</a></li>
                        <li class="nav-item"><a class="nav-link" href="/profile">Profile</a></li>
                        <li class="nav-item"><button id="theme-toggle-btn" class="btn btn-outline-secondary btn-sm ms-2" type="button">🌙 Dark</button></li>
                        <li class="nav-item"><a class="btn btn-outline-primary btn-sm ms-2" href="/your-courses">Your Course</a></li>
                        <li class="nav-item"><a class="btn btn-outline-secondary btn-sm ms-2" href="/wishlist">Wishlist</a></li>
                    </ul>
                </div>
            </div>
        </nav>`;
    }
}

function renderAdminNavbar() {
    const target = document.getElementById('admin-navbar');
    if (!target) return;
    target.innerHTML = `
    <nav class="navbar navbar-expand-lg navbar-light bg-white py-3 shadow-sm sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold text-primary" href="admin-dashboard">VijayAcademy Admin</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNav" aria-controls="adminNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="adminNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="admin-dashboard">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="/course-management">Courses</a></li>
                    <li class="nav-item"><a class="nav-link" href="/category-management">Category</a></li>
                    <li class="nav-item"><a class="nav-link" href="/user-management">Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="/contact-management">Manage Contact</a></li>
                    <li class="nav-item"><a class="nav-link" href="admin-profile">Profile</a></li>
                </ul>
            </div>
        </div>
    </nav>`;
}

function loadFooter() {
    const target = document.getElementById('footer-container');
    if (!target) return;
    target.innerHTML = `
    <footer class="footer py-5">
        <div class="container">
            <div class="row gy-4">
                <div class="col-md-4">
                    <h5 class="fw-bold footer-brand">VijayAcademy</h5>
                    <p class="mb-0">Modern online learning for ambitious students and professionals.</p>
                </div>
                <div class="col-md-2">
                    <h6 class="text-uppercase">Explore</h6>
                    <ul class="list-unstyled">
                        <li><a href="/courses" class="footer-link">Courses</a></li>
                        <li><a href="/contact" class="footer-link">Contact Us</a></li>
                        <li><a href="/wishlist" class="footer-link">Wishlist</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-uppercase">Support</h6>
                    <ul class="list-unstyled">
                        <li><a href="#" class="footer-link">Help Center</a></li>
                        <li><a href="#" class="footer-link">Terms</a></li>
                        <li><a href="#" class="footer-link">Privacy</a></li>
                    </ul>
                </div>
                <div class="col-md-3">
                    <h6 class="text-uppercase">Contact</h6>
                    <p class="mb-1"><i class="bi bi-envelope-fill me-2"></i>support@vijayacademy.com</p>
                    <p class="mb-0"><i class="bi bi-telephone-fill me-2"></i>+91 98765 43210</p>
                </div>
            </div>
            <div class="text-center mt-4 small text-secondary">© 2026 VijayAcademy. All rights reserved.</div>
        </div>
    </footer>`;
}