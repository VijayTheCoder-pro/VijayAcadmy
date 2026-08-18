@extends('master_layout.layout')
@push('css')
    {{-- <link rel="stylesheet" href="css/home.css"> --}}
    <link rel="stylesheet" href="{{ asset('css/my-courses   .css') }}">
@endpush
@section('title','Your Cources')
    
@section('content')
<body class="student-area">
    <div id="navbar-container"></div>
    <section class="student-layout py-4">
        <div class="container">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                <div>
                    <h2 class="fw-bold">Your Courses</h2>
                    <p class="text-secondary">Courses you are enrolled in and your current progress.</p>
                </div>
                <a href="{{' /courses '}}" class="btn btn-outline-primary">Browse more</a>
            </div>
            <div class="row gy-4">
                <div class="col-12 col-xl-8">
                    <div class="card rounded-4 shadow-sm overflow-hidden">
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Course</th>
                                        <th>Status</th>
                                        <th>Progress</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Modern JavaScript Essentials</td>
                                        <td><span class="badge bg-success">In progress</span></td>
                                        <td>42%</td>
                                        <td><a href="{{' /course-details '}}" class="btn btn-sm btn-primary">Continue</a></td>
                                    </tr>
                                    <tr>
                                        <td>PHP & Laravel Developer</td>
                                        <td><span class="badge bg-warning">In progress</span></td>
                                        <td>28%</td>
                                        <td><a href="{{' /course-details '}}" class="btn btn-sm btn-outline-primary">Resume</a></td>
                                    </tr>
                                    <tr>
                                        <td>Full Stack Developer Bootcamp</td>
                                        <td><span class="badge bg-info">Starting</span></td>
                                        <td>12%</td>
                                        <td><a href="{{' /course-details '}}" class="btn btn-sm btn-outline-primary">View</a></td>
                                    </tr>
                                    <tr>
                                        <td>Machine Learning with Python</td>
                                        <td><span class="badge bg-success">In progress</span></td>
                                        <td>64%</td>
                                        <td><a href="{{' /course-details '}}" class="btn btn-sm btn-primary">Continue</a></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-4">
                    <div class="card rounded-4 shadow-sm p-4 bg-white h-100">
                        <h5 class="fw-bold mb-3">Completion Overview</h5>
                        <p class="text-secondary">Track all enrolled courses and see how close you are to your next milestone.</p>
                        <div class="mb-4">
                            <div class="d-flex justify-content-between mb-2">
                                <span>Overall progress</span>
                                <strong>52%</strong>
                            </div>
                            <div class="progress rounded-pill" style="height: 10px;">
                                <div class="progress-bar bg-primary rounded-pill" style="width: 52%"></div>
                            </div>
                        </div>
                        <div>
                            <h6 class="mb-2">Upcoming course</h6>
                            <p class="text-secondary mb-1">UX Design Toolkit</p>
                            <small class="text-muted">Next lesson: Visual hierarchy</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
@push('js')
    
<script src="js/your-courses.js"></script>
@endpush