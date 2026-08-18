@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/courses.css') }}">
@endpush
@section('title','Courses')
    
@section('content')
    <div id="navbar-container"></div>
    <main class="page-content">
<!-- <section class="page-header py-5 bg-primary text-white text-center">
    <div class="container">
        <h1 class="display-6 fw-bold">Courses</h1>
        <p class="lead opacity-85">Browse learning paths and find the right course for your journey.</p>
    </div>
</section> -->
<section class="course-grid py-5">
    <div class="container">
        <div class="row mb-4 align-items-center">
            <div class="col-lg-8">
                <div class="input-group shadow-sm rounded overflow-hidden">
                    <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                    <input type="search" class="form-control" placeholder="Search courses" aria-label="Search courses">
                </div>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{' /course-details '}}" class="btn btn-outline-primary me-2">Popular Course</a>
                <a href="create-course.html" class="btn btn-primary">Add Course</a>
            </div>
        </div>
        <div class="row g-4">
            <!-- Sample courses (images are placeholders you can replace later) -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/js/600/350" class="card-img-top" alt="Modern JavaScript">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-primary">Web</span>
                            <span class="text-muted">Beginner</span>
                        </div>
                        <h5 class="card-title">Modern JavaScript Essentials</h5>
                        <p class="card-text">Master JavaScript fundamentals and modern workflows for front-end applications.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">12 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-primary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/design/600/350" class="card-img-top" alt="Design Systems">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-success">Design</span>
                            <span class="text-muted">Intermediate</span>
                        </div>
                        <h5 class="card-title">Design Systems & UI Kit</h5>
                        <p class="card-text">Create polished digital products with modern design systems and prototyping workflows.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">18 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-success">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/startup/600/350" class="card-img-top" alt="Startup Growth">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-warning">Business</span>
                            <span class="text-muted">Advanced</span>
                        </div>
                        <h5 class="card-title">Startup Growth Strategy</h5>
                        <p class="card-text">Learn to launch products, grow customers, and manage high-performing teams.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">20 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-warning">View</a>
                    </div>
                </article>
            </div>
            <!-- Additional requested sample courses -->
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/gym/600/350" class="card-img-top" alt="Home Workout">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-info">Fitness</span>
                            <span class="text-muted">All Levels</span>
                        </div>
                        <h5 class="card-title">Home Workout - No Equipment</h5>
                        <p class="card-text">Full-body home routines without equipment — calisthenics and bodyweight training.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">30 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-info">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/webdesigner/600/350" class="card-img-top" alt="Web Designer">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-primary">Web</span>
                            <span class="text-muted">Beginner</span>
                        </div>
                        <h5 class="card-title">Web Designer Essentials</h5>
                        <p class="card-text">Design beautiful websites with layouts, typography, and visual hierarchy.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">15 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-primary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/webdev/600/350" class="card-img-top" alt="Web Developer">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-primary">Web</span>
                            <span class="text-muted">Intermediate</span>
                        </div>
                        <h5 class="card-title">Web Developer - Frontend & Backend</h5>
                        <p class="card-text">Build dynamic websites using modern JavaScript frameworks and server-side APIs.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">28 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-primary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/php/600/350" class="card-img-top" alt="PHP Developer">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-secondary">Backend</span>
                            <span class="text-muted">Beginner</span>
                        </div>
                        <h5 class="card-title">PHP & Laravel Developer</h5>
                        <p class="card-text">Learn PHP fundamentals and build applications with Laravel framework.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">22 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-secondary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/fullstack/600/350" class="card-img-top" alt="Full Stack">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-dark">Full-Stack</span>
                            <span class="text-muted">Advanced</span>
                        </div>
                        <h5 class="card-title">Full Stack Developer Bootcamp</h5>
                        <p class="card-text">From UI to backend - become a full stack developer with real-world projects.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">40 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-dark">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/ml/600/350" class="card-img-top" alt="Machine Learning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-info">AI/ML</span>
                            <span class="text-muted">Intermediate</span>
                        </div>
                        <h5 class="card-title">Machine Learning with Python</h5>
                        <p class="card-text">Supervised and unsupervised learning, model evaluation, and pipelines using Python.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">35 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-info">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/db/600/350" class="card-img-top" alt="Databases">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-secondary">Data</span>
                            <span class="text-muted">Beginner</span>
                        </div>
                        <h5 class="card-title">Databases with Python</h5>
                        <p class="card-text">Learn SQL, ORMs and building data-driven apps using Python.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">16 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-secondary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/cpp/600/350" class="card-img-top" alt="C++">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-primary">Programming</span>
                            <span class="text-muted">Beginner</span>
                        </div>
                        <h5 class="card-title">Learn C++: From Basics to Advanced</h5>
                        <p class="card-text">Fundamentals of C++ programming, data structures, and problem solving.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">24 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-primary">View</a>
                    </div>
                </article>
            </div>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="card course-card border-0 h-100 shadow-sm">
                    <img src="https://picsum.photos/seed/deep/600/350" class="card-img-top" alt="Deep Learning">
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="badge bg-info">AI</span>
                            <span class="text-muted">Advanced</span>
                        </div>
                        <h5 class="card-title">Deep Learning Fundamentals</h5>
                        <p class="card-text">Neural networks, CNNs, RNNs and practical deep learning workflows.</p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        <small class="text-muted">42 lessons</small>
                        <a href="{{' /course-details '}}" class="stretched-link text-info">View</a>
                    </div>
                </article>
            </div>
        </div>
    </div>
</section>
</main>
@endsection
@push('js')
    
<script src="js/courses.js"></script>
@endpush