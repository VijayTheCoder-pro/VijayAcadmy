@extends('admin.admin-layout.layout')
@section('title', 'Admin Profile')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-profile.css') }}">
@endpush

@section('content')

    <!-- Page Header -->
    <div class="page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold text-white mb-1"><i class="bi bi-person-circle"></i> Admin Profile</h2>
            <p class="text-secondary mb-0">Manage your administrator profile and account settings.</p>
        </div>
        <a href="/admin-index" class="btn btn-outline-light">
            <i class="bi bi-arrow-left me-1"></i> Back to Dashboard
        </a>
    </div>

    <div class="row g-4">
        <!-- Profile Summary Card -->
        <div class="col-lg-4">
            <div class="card rounded-4 bg-white shadow-sm p-4 border-0 h-100">
                <div class="text-center mb-4">
                    <div class="avatar-large d-inline-flex align-items-center justify-content-center mb-3">
                        A
                    </div>
                    <h4 class="fw-bold mb-1">{{ $admin->name ?? 'Admin' }}</h4>
                    <p class="text-secondary mb-0">{{ $admin->email ?? 'admin@vijayacademy.com' }}</p>
                    <span class="badge rounded-pill bg-primary-subtle text-primary mt-2 px-3 py-2">Super Admin</span>
                </div>

                <hr>

                <ul class="list-unstyled mb-0">
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary">Role</span>
                        <span class="fw-semibold">Super Admin</span>
                    </li>
                    <li class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-secondary">Phone</span>
                        <span class="fw-semibold">+91 98765 43210</span>
                    </li>
                    <li class="d-flex justify-content-between py-2">
                        <span class="text-secondary">Member since</span>
                        <span class="fw-semibold">2023</span>
                    </li>
                </ul>

                <hr>

                <p class="text-secondary small mb-0">
                    Responsible for governance, quality control, and admin operations across VijayAcademy.
                </p>
            </div>
        </div>

        <!-- Edit Form Card -->
        <div class="col-lg-8">
            <div class="card rounded-4 bg-white shadow-sm p-4 border-0">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0"><i class="bi bi-pencil-square me-2 text-primary"></i>Edit Details</h5>
                </div>

                <form method="POST">
                    @csrf

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-person me-1 text-primary"></i>Name
                            </label>
                            <input type="text" class="form-control" name="name" value="{{ $admin->name ?? 'Admin' }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-envelope me-1 text-primary"></i>Email
                            </label>
                            <input type="email" class="form-control" name="email" value="{{ $admin->email ?? '' }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-telephone me-1 text-primary"></i>Phone
                            </label>
                            <input type="tel" class="form-control" name="phone" value="{{ $admin->phone ?? '' }}" placeholder="+91 98765 43210">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-lock me-1 text-primary"></i>New Password
                            </label>
                            <input type="password" class="form-control" name="password" placeholder="Leave blank to keep current">
                        </div>

                        <div class="col-12">
                            <label class="form-label fw-semibold">
                                <i class="bi bi-lock-check me-1 text-primary"></i>Confirm Password
                            </label>
                            <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm new password">
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4">
                        <button type="reset" class="btn btn-light">Reset</button>
                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-check-circle me-1"></i> Save Changes
                        </button>
                    </div>
                </form>
            </div>

            <!-- Recent actions -->
            <div class="card rounded-4 bg-white shadow-sm p-4 border-0 mt-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-clock-history me-2 text-primary"></i>Recent Actions</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex align-items-center gap-3 px-0">
                        <span class="avatar-circle bg-success text-white">OK</span>
                        <span class="fw-semibold">Approved new course proposals</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center gap-3 px-0">
                        <span class="avatar-circle bg-warning text-white">RV</span>
                        <span class="fw-semibold">Reviewed pending user requests</span>
                    </li>
                    <li class="list-group-item d-flex align-items-center gap-3 px-0">
                        <span class="avatar-circle bg-info text-white">CA</span>
                        <span class="fw-semibold">Updated category structure</span>
                    </li>
                </ul>
            </div>
        </div>
    </div>

@endsection

@push('js')
    <script src="{{ asset('assets/js/admin-profile.js') }}"></script>
@endpush
