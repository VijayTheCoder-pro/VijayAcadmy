@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/my-courses.css') }}">
@endpush
@section('title','My courses')
    
@section('content')
<body class="student-area">
    <div id="navbar-container"></div>
    <section class="student-layout py-4">
<div class="container">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
        <div>
            <h2 class="fw-bold">My Courses</h2>
            <p class="text-secondary">Your active courses and recent progress.</p>
        </div>
        <a href="{{' /courses '}}" class="btn btn-outline-primary">Explore more</a>
    </div>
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
                        <td>UI / UX Design Masterclass</td>
                        <td><span class="badge bg-warning">Paused</span></td>
                        <td>67%</td>
                        <td><a href="{{' /course-details '}}" class="btn btn-sm btn-outline-primary">Resume</a></td>
                    </tr>
                    <tr>
                        <td>Project Management Essentials</td>
                        <td><span class="badge bg-success">Completed</span></td>
                        <td>100%</td>
                        <td><a href="#" class="btn btn-sm btn-secondary">Certificate</a></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
</section>
@endsection
@push('js')
    
<script src="js/my-courses.js"></script>
@endpush
