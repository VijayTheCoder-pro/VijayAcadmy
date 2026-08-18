@extends('master_layout.layout')
@push('css')
    {{-- <link rel="stylesheet" href="css/home.css"> --}}
    <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endpush
@section('title','Dashboard')
    
@section('content')
<body class="student-area">
    <div id="navbar-container"></div>
    <section class="student-layout py-4">
<div class="container">
    <div class="row gy-4">
        <div class="col-12">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                <div>
                    <h2 class="fw-bold">Student Dashboard</h2>
                    <p class="text-secondary">Welcome back, Vijay. Continue your journey with top-rated courses.</p>
                </div>
                <a href="{{' /courses '}}" class="btn btn-primary">Browse Courses</a>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card p-4 rounded-4 shadow-sm bg-white h-100">
                <h6 class="text-uppercase text-secondary">Active courses</h6>
                <h3 class="fw-bold">5</h3>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card p-4 rounded-4 shadow-sm bg-white h-100">
                <h6 class="text-uppercase text-secondary">Course complete</h6>
                <h3 class="fw-bold">72%</h3>
                <p class="text-secondary mb-0">Overall learning completion</p>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card p-4 rounded-4 shadow-sm bg-white h-100">
                <h6 class="text-uppercase text-secondary">Certificates</h6>
                <h3 class="fw-bold">3</h3>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="dashboard-card p-4 rounded-4 shadow-sm bg-white h-100">
                <h6 class="text-uppercase text-secondary">Mentor messages</h6>
                <h3 class="fw-bold">8</h3>
            </div>
        </div>
        <div class="col-12">
            <div class="card rounded-4 shadow-sm p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h4 class="fw-bold mb-0">Learning Activity</h4>
                    <span class="text-secondary">Updated today</span>
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <div class="activity-item p-3 rounded-4 bg-light h-100">
                            <h6>JavaScript Mastery</h6>
                            <p class="text-secondary mb-2">42% complete</p>
                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar bg-primary rounded-pill" style="width:42%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="activity-item p-3 rounded-4 bg-light h-100">
                            <h6>UX Design Toolkit</h6>
                            <p class="text-secondary mb-2">67% complete</p>
                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar bg-success rounded-pill" style="width:67%"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="activity-item p-3 rounded-4 bg-light h-100">
                            <h6>Business Leadership</h6>
                            <p class="text-secondary mb-2">80% complete</p>
                            <div class="progress rounded-pill" style="height:8px;">
                                <div class="progress-bar bg-warning rounded-pill" style="width:80%"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
@push('js')
    
<script src="js/dashboard.js"></script>
@endpush
