@extends('admin.admin-layout.layout')
@section('title', 'Review-Management')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/review-management.css') }}">
@endpush
@section('content')
    <link rel="stylesheet" href="css/.css">

    <body class="admin-area">
        <div id="admin-navbar"></div>
        <div class="admin-wrapper">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-12">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <div>
                                <h2 class="fw-bold text-white">Review Management</h2>
                                <p class="text-secondary">Approve and manage course reviews from learners.</p>
                            </div>
                            <a href="#" class="btn btn-secondary">Pending Reviews</a>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="list-group">
                            <div class="list-group-item list-group-item-action rounded-4 mb-3 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1">Excellent course!</h5>
                                        <p class="text-secondary mb-1">"This program helped me launch my first frontend
                                            project. Highly recommended."</p>
                                        <small class="text-muted">by Shreya | Full Stack Developer Bootcamp</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-success">Approved</span>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item list-group-item-action rounded-4 mb-3 bg-white shadow-sm">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h5 class="mb-1">Clear and practical.</h5>
                                        <p class="text-secondary mb-1">"The lessons are structured and the exercises are
                                            very helpful."</p>
                                        <small class="text-muted">by Ravi | UI / UX Design Masterclass</small>
                                    </div>
                                    <div class="text-end">
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endsection
    @push('js')
        <script src="{{ asset('assets/js/review-management.js') }}"></script>
    @endpush
