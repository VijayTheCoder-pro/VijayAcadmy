@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/course-details.css') }}">
@endpush
@section('title', 'Details')

@section('content')
    <div id="navbar-container"></div>
    <main class="page-content">
        <section class="course-header py-5 bg-secondary text-white">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-8">
                        <span class="badge bg-primary mb-3">Web Development</span>
                        <h1 class="fw-bold">Full Stack Developer Bootcamp</h1>
                        <p class="lead text-white-75">A complete course for learners who want to build web applications from
                            scratch.</p>
                        <div class="d-flex flex-wrap gap-3 text-white-75">
                            <span><i class="bi bi-person-fill"></i> 18 instructors</span>
                            <span><i class="bi bi-clock-fill"></i> 42 hours content</span>
                            <span><i class="bi bi-bar-chart-line"></i> 4.9 rating</span>
                        </div>
                    </div>
                    <div class="col-lg-4 mt-4 mt-lg-0">
                        <div class="course-summary bg-white rounded-4 p-4 shadow-sm text-dark">
                            <h5 class="fw-bold">Enroll now</h5>
                            <p class="text-secondary">Start learning today with a modern course structure.</p>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <strong class="fs-4 ">₹1,299</strong>
                                <span class="badge bg-success">Best Value</span>
                            </div>
                            <a href="{{' /register '}}" class="btn btn-primary w-100">Register</a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <section class="course-details py-5">
            <div class="container">
                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                            <h4 class="fw-bold mb-3">Course Overview</h4>
                            <p class="text-secondary">This course covers modern HTML, CSS, JavaScript, Bootstrap, and real
                                deployment workflows for responsive site creation.</p>
                            <h5 class="mt-4">What you will learn</h5>
                            <ul class="list-unstyled text-secondary">
                                <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Responsive frontend
                                    architecture</li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Interactive UI
                                    components</li>
                                <li class="mb-2"><i class="bi bi-check2-circle text-primary me-2"></i>Professional project
                                    portfolio</li>
                            </ul>
                        </div>
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
                            <h4 class="fw-bold mb-3">Curriculum</h4>
                            <div class="accordion" id="curriculumAccordion">
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingOne">
                                        <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseOne">Module 1: Foundations</button>
                                    </h2>
                                    <div id="collapseOne" class="accordion-collapse collapse show"
                                        data-bs-parent="#curriculumAccordion">
                                        <div class="accordion-body text-secondary">HTML structure, semantic elements,
                                            responsive grid systems, and accessibility best practices.</div>
                                    </div>
                                </div>
                                <div class="accordion-item">
                                    <h2 class="accordion-header" id="headingTwo">
                                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                            data-bs-target="#collapseTwo">Module 2: Interactive UI</button>
                                    </h2>
                                    <div id="collapseTwo" class="accordion-collapse collapse"
                                        data-bs-parent="#curriculumAccordion">
                                        <div class="accordion-body text-secondary">JavaScript DOM manipulation, Bootstrap
                                            components, form interactions, and animation patterns.</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <aside class="col-lg-4">
                        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-light">
                            <h5 class="fw-bold mb-3">Instructor</h5>
                            <div class="d-flex align-items-center">
                                <div class="avatar rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3"
                                    style="width:56px;height:56px;">V</div>
                                <div>
                                    <h6 class="mb-0">Vijay Kumar</h6>
                                    <small class="text-secondary">Lead Instructor</small>
                                </div>
                            </div>
                        </div>
                        <div class="card border-0 shadow-sm rounded-4 p-4">
                            <h5 class="fw-bold mb-3">Student Reviews</h5>
                            <p class="text-secondary mb-2"><i class="bi bi-star-fill text-warning"></i> 4.9 / 5</p>
                            <p class="text-secondary">"Excellent structure and realistic projects. Perfect for beginners."
                            </p>
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </main>
@endsection


@push('js')
    <script src="js/course-details.js"></script>
@endpush
