<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | VijayAcademy Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.4/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-dashboard.css') }}">
    @stack('css')
</head>
<body class="admin-layout" data-bs-theme="dark">

    {{-- ===== Sidebar ===== --}}
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="sidebar-brand">
            <i class="bi bi-mortarboard"></i>
            <span>VijayAcademy</span>
            <small>Admin Panel</small>
        </div>

        <nav class="sidebar-nav">
            <p class="nav-label">Main</p>
            <a href="/admin-index" class="sidebar-link {{ request()->is('admin-index') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i><span>Dashboard</span>
            </a>
            <a href="/course-management" class="sidebar-link {{ request()->is('course-management') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i><span>Courses</span>
            </a>
            <a href="/user-management" class="sidebar-link {{ request()->is('user-management') ? 'active' : '' }}">
                <i class="bi bi-people"></i><span>Users</span>
            </a>
            <a href="/category-management" class="sidebar-link {{ request()->is('category-management') ? 'active' : '' }}">
                <i class="bi bi-tags"></i><span>Categories</span>
            </a>
            <a href="/review-management" class="sidebar-link {{ request()->is('review-management') ? 'active' : '' }}">
                <i class="bi bi-chat-left-text"></i><span>Reviews</span>
            </a>
            <a href="/manage-contact" class="sidebar-link {{ request()->is('manage-contact') ? 'active' : '' }}">
                <i class="bi bi-envelope"></i><span>Messages</span>
            </a>

            <p class="nav-label">Account</p>
            <a href="/admin/profile" class="sidebar-link {{ request()->is('admin/profile') ? 'active' : '' }}">
                <i class="bi bi-person-circle"></i><span>Profile</span>
            </a>
        </nav>

        <div class="sidebar-footer">
            <a href="/admin/logout" class="sidebar-link text-danger">
                <i class="bi bi-box-arrow-right"></i><span>Logout</span>
            </a>
        </div>
    </aside>

    <div class="admin-backdrop" id="adminBackdrop" onclick="toggleAdminSidebar()"></div>

    {{-- ===== Main area ===== --}}
    <div class="admin-main">
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button type="button" class="btn btn-link border-0 p-0 text-white fs-4 d-lg-none"
                        onclick="toggleAdminSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <div class="greeting">
                    <i class="bi bi-building me-1"></i>
                    <small>Administrator</small>
                </div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="/" class="btn btn-sm btn-outline-light">
                    <i class="bi bi-box-arrow-in-left me-1"></i>
                    <span class="d-none d-md-inline">Back to Site</span>
                </a>
                <div class="dropdown">
                    <span class="admin-avatar" data-bs-toggle="dropdown" aria-expanded="false">A</span>
                    <ul class="dropdown-menu dropdown-menu-end shadow rounded-3">
                        <li><h6 class="dropdown-header">Administrator</h6></li>
                        <li><a class="dropdown-item" href="/admin/profile"><i class="bi bi-person me-2"></i>My Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="/admin/logout"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </header>

        <main class="admin-content">
