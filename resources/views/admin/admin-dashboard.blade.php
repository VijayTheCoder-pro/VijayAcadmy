@extends('admin.admin-layout.layout')
@section('title', 'Dashboard')

@section('content')

    <!-- Page Header -->
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1"><i class="bi bi-speedometer2"></i> Dashboard</h2>
            <p class="text-secondary mb-0">Platform overview and quick management tools.</p>
        </div>
        <a href="/admin-index" class="btn btn-primary">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </a>
    </div>

    <!-- Stat Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-6 col-xl-3">
            <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-primary h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-uppercase text-secondary small mb-1">Total Courses</h6>
                        <h3 class="fw-bold mb-0">{{ $courses_count ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                        <i class="bi bi-journal-bookmark fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-success h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-uppercase text-secondary small mb-1">Total Users</h6>
                        <h3 class="fw-bold mb-0">{{ $users_count ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 p-3">
                        <i class="bi bi-people fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-info h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-uppercase text-secondary small mb-1">Reviews</h6>
                        <h3 class="fw-bold mb-0">{{ $reviews_count ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 p-3">
                        <i class="bi bi-star fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-warning h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h6 class="text-uppercase text-secondary small mb-1">Messages</h6>
                        <h3 class="fw-bold mb-0">{{ $contacts_count ?? 0 }}</h3>
                    </div>
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                        <i class="bi bi-envelope fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Management Tools -->
    <div class="card rounded-4 bg-white shadow-sm p-4 border-0 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0"><i class="bi bi-gear me-2 text-primary"></i>Management Tools</h5>
            <a href="/category-management" class="btn btn-sm btn-outline-primary">View all</a>
        </div>
        <div class="row g-3">
            <div class="col-md-4 col-lg-2">
                <a href="/course-management" class="management-link">
                    <i class="bi bi-journal-bookmark"></i><span>Courses</span>
                </a>
            </div>
            <div class="col-md-4 col-lg-2">
                <a href="/user-management" class="management-link">
                    <i class="bi bi-people"></i><span>Users</span>
                </a>
            </div>
            <div class="col-md-4 col-lg-2">
                <a href="/category-management" class="management-link">
                    <i class="bi bi-tags"></i><span>Categories</span>
                </a>
            </div>
            <div class="col-md-4 col-lg-2">
                <a href="/review-management" class="management-link">
                    <i class="bi bi-chat-left-text"></i><span>Reviews</span>
                </a>
            </div>
            <div class="col-md-4 col-lg-2">
                <a href="/manage-contact" class="management-link">
                    <i class="bi bi-envelope"></i><span>Messages</span>
                </a>
            </div>
            <div class="col-md-4 col-lg-2">
                <a href="/admin/profile" class="management-link">
                    <i class="bi bi-person-circle"></i><span>Profile</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Recent Activity -->
    <div class="card rounded-4 bg-white shadow-sm p-4 border-0">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-activity me-2 text-primary"></i>Recent Activity</h5>
            <a href="/user-management" class="text-primary text-decoration-none small fw-semibold">
                View all <i class="bi bi-arrow-right"></i>
            </a>
        </div>
        <div class="table-responsive">
            <table class="table mb-0 align-middle">
                <thead>
                    <tr class="text-secondary small text-uppercase">
                        <th class="fw-semibold border-0">User</th>
                        <th class="fw-semibold border-0">Action</th>
                        <th class="fw-semibold border-0">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-primary text-white">RS</div>
                                <span class="fw-semibold">Riya Sharma</span>
                            </div>
                        </td>
                        <td class="text-secondary">Enrolled in UI / UX Design Masterclass</td>
                        <td><span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Completed</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-warning text-white">RS</div>
                                <span class="fw-semibold">Rohan Singh</span>
                            </div>
                        </td>
                        <td class="text-secondary">Submitted review request</td>
                        <td><span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">Review</span></td>
                    </tr>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div class="avatar-circle bg-info text-white">AP</div>
                                <span class="fw-semibold">Anita Patel</span>
                            </div>
                        </td>
                        <td class="text-secondary">Created a new course draft</td>
                        <td><span class="badge rounded-pill bg-info-subtle text-info px-3 py-2">Draft</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

@endsection

@push('js')
    <script src="{{ asset('assets/js/admin-dashboard.js') }}"></script>
@endpush
