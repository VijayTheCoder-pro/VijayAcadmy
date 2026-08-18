@extends('admin.admin-layout.layout')
@section('title', 'Course-Management')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/course-management.css') }}">
@endpush
@section('content')

    <body class="admin-area">
        <div id="admin-navbar"></div>
        <div class="admin-wrapper">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                            <div>
                                <h2 class="fw-bold text-white">Course Management</h2>
                                <p class="text-secondary">Manage the course catalog and review content quality.</p>
                            </div>
                            <a href="#" class="btn btn-primary">Add New Course</a>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card rounded-4 bg-white shadow-sm overflow-hidden">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Full Stack Developer Bootcamp</td>
                                            <td>Web Development</td>
                                            <td><span class="badge bg-success">Published</span></td>
                                            <td><a href="#" class="btn btn-sm btn-outline-primary">Edit</a></td>
                                        </tr>
                                        <tr>
                                            <td>UI / UX Design Masterclass</td>
                                            <td>Design</td>
                                            <td><span class="badge bg-warning text-dark">Pending</span></td>
                                            <td><a href="#" class="btn btn-sm btn-outline-secondary">Review</a></td>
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
        <script src="{{ asset('/assets/js/course-management.js') }}"></script>
    @endpush
