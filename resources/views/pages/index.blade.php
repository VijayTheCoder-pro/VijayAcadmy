@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/home.css') }}">
@endpush
@section('title','Home page')
    
@section('content')
    <div id="navbar-container"></div>
    <main class="page-content">
<section class="hero bg-light py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <span class="badge bg-primary mb-3">VijayAcademy</span>
                <h1 class="display-5 fw-bold">Learn with confidence, build your future.</h1>
                <p class="lead text-secondary">Explore courses from top instructors, track progress, and grow your career with modern learning experiences.</p>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{' /courses '}}" class="btn btn-primary btn-lg">Browse Courses</a>
                    <a href="{{' /register '}}" class="btn btn-outline-secondary btn-lg">Start Learning</a>
                </div>
            </div>
            <div class="col-lg-6 mt-4 mt-lg-0">
                <div class="hero-card p-4 rounded-4 shadow-sm bg-white">
                    <div class="d-flex align-items-center mb-4">
                        <span class="display-4 text-primary me-3"><i class="bi bi-laptop"></i></span>
                        <div>
                            <h5 class="mb-1">250+ Expert courses</h5>
                            <p class="mb-0 text-secondary">Designed for learners of every level.</p>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="course-card rounded-4 p-3 bg-light">
                                <h6>Web Development</h6>
                                <p class="mb-0 text-muted">Responsive, modern UI</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="course-card rounded-4 p-3 bg-light">
                                <h6>Data Science</h6>
                                <p class="mb-0 text-muted">Analytics and ML tools</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="course-card rounded-4 p-3 bg-light">
                                <h6>Design</h6>
                                <p class="mb-0 text-muted">UX, UI, branding</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="course-card rounded-4 p-3 bg-light">
                                <h6>Business</h6>
                                <p class="mb-0 text-muted">Leadership and strategy</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<section class=" py-5">
    <div class="container">
        <div class="row text-center gy-4">
            <div class="col-md-4">
                <div class="feature-card p-4 rounded-4 shadow-sm h-100">
                    <span class="display-6 text-primary mb-3 d-block"><i class="bi bi-award"></i></span>
                    <h5 class="fw-bold">Trusted Educators</h5>
                    <p class="text-secondary">High-quality instructors from top industries.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4 rounded-4 shadow-sm h-100">
                    <span class="display-6 text-primary mb-3 d-block"><i class="bi bi-clock-history"></i></span>
                    <h5 class="fw-bold">Learn Anytime</h5>
                    <p class="text-secondary">Flexible learning on desktop and mobile.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-card p-4 rounded-4 shadow-sm h-100">
                    <span class="display-6 text-primary mb-3 d-block"><i class="bi bi-bar-chart-line"></i></span>
                    <h5 class="fw-bold">Career Growth</h5>
                    <p class="text-secondary">Certification-ready curriculum and skills.</p>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="popular-courses py-5">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <span class="text-uppercase text-primary small">Popular</span>
                <h2 class="fw-bold">Featured Courses</h2>
            </div>
            <a href="{{' /courses '}}" class="text-decoration-none">View all courses <i class="bi bi-arrow-right"></i></a>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card course-card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="badge bg-primary mb-3">Web</div>
                        <h5>Full Stack Developer Bootcamp</h5>
                        <p class="text-secondary">Build modern responsive applications using real projects.</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted">4.8 <i class="bi bi-star-fill text-warning"></i></span>
                        <a href="{{' /course-details '}}" class="text-primary">Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card course-card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="badge bg-success mb-3">Design</div>
                        <h5>UI / UX Design Masterclass</h5>
                        <p class="text-secondary">Learn advanced design systems for web and mobile.</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted">4.7 <i class="bi bi-star-fill text-warning"></i></span>
                        <a href="{{' /course-details '}}" class="text-primary">Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card course-card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="badge bg-warning mb-3">Business</div>
                        <h5>Project Management Essentials</h5>
                        <p class="text-secondary">Master planning, execution, and team leadership skills.</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted">4.9 <i class="bi bi-star-fill text-warning"></i></span>
                        <a href="{{' /course-details '}}" class="text-primary">Details</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card course-card shadow-sm border-0 h-100">
                    <div class="card-body">
                        <div class="badge bg-info mb-3">Data</div>
                        <h5>Data Analytics with Python</h5>
                        <p class="text-secondary">Analyze real datasets and build insights with Python.</p>
                    </div>
                    <div class="card-footer bg-white border-top-0 d-flex justify-content-between align-items-center">
                        <span class="text-muted">4.8 <i class="bi bi-star-fill text-warning"></i></span>
                        <a href="{{' /course-details '}}" class="text-primary">Details</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>
@push('js')
    <script src="js/home.js"></script>
@endpush
@endsection
