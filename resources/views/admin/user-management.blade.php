@extends('admin.admin-layout.layout')
@section('title', 'User-Management')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/user-management.css') }}">
@endpush
@section('content')

    <body class="admin-area">
        <div id="admin-navbar"></div>
        <div class="admin-wrapper">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h2 class="fw-bold text-white">User Management</h2>
                                <p class="text-secondary">Review students and instructors across the platform.</p>
                            </div>
                            <a href="#" class="btn btn-outline-light">Export List</a>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card rounded-4 bg-white shadow-sm overflow-hidden">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Name</th>
                                            <th>Role</th>
                                            <th>Status</th>
                                            <th>Manage</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Ankit Jain</td>
                                            <td>Student</td>
                                            <td><span class="badge bg-success">Active</span></td>
                                            <td><a href="#" class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>Neha Verma</td>
                                            <td>Instructor</td>
                                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                                            <td><a href="#" class="btn btn-sm btn-outline-secondary">Approve</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('js')
        <script src="{{ asset('assets/js/user-management.js') }}"></script>
    @endpush
