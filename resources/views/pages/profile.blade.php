@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/profile.css') }}"> 
@endpush
@section('title','Profile')
    
@section('content')
<body class="student-area">
    <div id="navbar-container"></div>
    <section class="student-layout py-4">
<div class="container">
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4 bg-white">
                <div class="text-center mb-4">
                    <div class="avatar-large rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3">V</div>
                    <h4 class="fw-bold">Vijay Kumar</h4>
                    <p class="text-secondary">Student at VijayAcademy</p>
                    <div class="btn-group mt-3">
                        <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Quick access
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="dashboard.html">Dashboard</a></li>
                            <li><a class="dropdown-item" href="your-{{" /courses "}}">Enrolled Courses</a></li>
                            <li><a class="dropdown-item" href="settings.html">Settings</a></li>
                        </ul>
                    </div>
                </div>
                <div class="profile-meta">
                    <p><strong>Email:</strong> vijay@example.com</p>
                    <p><strong>Location:</strong> Mumbai, India</p>
                    <p><strong>Member since:</strong> 2024</p>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card rounded-4 shadow-sm p-4 bg-white">
                <h4 class="fw-bold mb-3">Profile Details</h4>
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="profile-field p-3 rounded-4 bg-light">
                            <strong>Current Course</strong>
                            <p class="text-secondary mb-0">Modern JavaScript Essentials</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="profile-field p-3 rounded-4 bg-light">
                            <strong>Learning Style</strong>
                            <p class="text-secondary mb-0">Project-driven</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="profile-field p-3 rounded-4 bg-light">
                            <strong>Achievements</strong>
                            <p class="text-secondary mb-0">3 certificates earned</p>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="profile-field p-3 rounded-4 bg-light">
                            <strong>Next milestone</strong>
                            <p class="text-secondary mb-0">Complete UX Design Module</p>
                        </div>
                    </div>
                </div>
                <div class="mt-4">
                    <h5 class="fw-bold">About</h5>
                    <p class="text-secondary">Vijay is a motivated learner focusing on frontend development and digital product design. He is building a portfolio of responsive web projects.</p>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
@push('js')
<script src="js/profile.js"></script>
@endpush