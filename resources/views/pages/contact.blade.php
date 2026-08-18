@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/contact.css') }}">
@endpush
@section('title', 'Contact Us')

@section('content')
    <div id="navbar-container"></div>

    <main class="page-content">
        <!-- Contact Hero Section -->
        <section class="contact-hero py-5">
            <div class="container">
                <div class="row justify-content-center text-center">
                    <div class="col-lg-8">
                        <span class="badge bg-primary mb-3 px-3 py-2">Get in Touch</span>
                        <h1 class="display-4 fw-bold mb-3">We'd Love to Hear From You</h1>
                        <p class="lead mb-0 opacity-75">
                            Have a question about our courses, partnerships, or just want to say hello?
                            Drop us a message and our team will get back to you within 24 hours.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Info Cards -->
        <section class="contact-info py-4">
            <div class="container">
                <div class="row g-4">
                    <div class="col-md-4">
                        <div class="info-card text-center p-4 rounded-4 h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-geo-alt-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Our Location</h5>
                            <p class="mb-0 opacity-75">123 Learning Street, Education City<br>India - 110001</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card text-center p-4 rounded-4 h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-envelope-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Email Us</h5>
                            <p class="mb-0 opacity-75">support@vijayacademy.com<br>info@vijayacademy.com</p>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-card text-center p-4 rounded-4 h-100">
                            <div class="icon-wrapper mb-3">
                                <i class="bi bi-telephone-fill"></i>
                            </div>
                            <h5 class="fw-bold mb-2">Call Us</h5>
                            <p class="mb-0 opacity-75">+91 98765 43210<br>Mon - Sat, 9AM - 6PM</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Contact Form Section -->
        <section class="contact-form-section py-5">
            <div class="container">
                <div class="row g-5 align-items-start">
                    <!-- Left Side -->
                    <div class="col-lg-5">
                        <div class="contact-left-content">
                            <h2 class="fw-bold mb-4">Let's Start a Conversation</h2>
                            <p class="opacity-75 mb-4">
                                Whether you're looking to enroll in a course, become an instructor, or explore enterprise
                                solutions — we're here to help you every step of the way.
                            </p>

                            <div class="feature-list">
                                <div class="feature-item d-flex align-items-center mb-3">
                                    <span class="feature-icon me-3"><i
                                            class="bi bi-check-circle-fill text-primary"></i></span>
                                    <span class="opacity-75">Average response time: <strong>Under 2 hours</strong></span>
                                </div>
                                <div class="feature-item d-flex align-items-center mb-3">
                                    <span class="feature-icon me-3"><i
                                            class="bi bi-check-circle-fill text-primary"></i></span>
                                    <span class="opacity-75">Dedicated support team available</span>
                                </div>
                                <div class="feature-item d-flex align-items-center mb-3">
                                    <span class="feature-icon me-3"><i
                                            class="bi bi-check-circle-fill text-primary"></i></span>
                                    <span class="opacity-75">Multi-language support offered</span>
                                </div>
                                <div class="feature-item d-flex align-items-center">
                                    <span class="feature-icon me-3"><i
                                            class="bi bi-check-circle-fill text-primary"></i></span>
                                    <span class="opacity-75">100% satisfaction guaranteed</span>
                                </div>
                            </div>

                            <div class="social-links mt-5">
                                <p class="fw-bold mb-3">Follow Us</p>
                                <div class="d-flex gap-3">
                                    <a href="#" class="social-icon"><i class="bi bi-facebook"></i></a>
                                    <a href="#" class="social-icon"><i class="bi bi-twitter-x"></i></a>
                                    <a href="#" class="social-icon"><i class="bi bi-linkedin"></i></a>
                                    <a href="#" class="social-icon"><i class="bi bi-instagram"></i></a>
                                    <a href="#" class="social-icon"><i class="bi bi-youtube"></i></a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Side - Form -->
                    <div class="col-lg-7">
                        <div class="form-wrapper p-4 p-md-5 rounded-4 shadow-sm">
                            <h3 class="fw-bold mb-4">Send us a Message</h3>

                            @if (Session('success'))
                                <div id="successMessage" class="alert alert-success mt-4" role="alert">
                                    <div class="d-flex align-items-center">
                                        <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                                        <div>
                                            {{ session('success') }}
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <form id="contactForm" action="{{route('contact.submit')}}" method="post">
                                @csrf
                                <div class="row g-3">
                                    <!-- Full Name -->
                                    <div class="col-md-6">
                                        <label for="fullName" class="form-label fw-semibold">Full Name <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0">
                                                <i class="bi bi-person"></i>
                                            </span>
                                            <input type="text"
                                                class="form-control border-start-0 ps-0 @error('fullname') is-invalid @enderror"
                                                id="fullName" name="fullname" placeholder="John Doe" required>
                                        </div>
                                        @error('fullname')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="col-md-6">
                                        <label for="email" class="form-label fw-semibold">Email Address <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0">
                                                <i class="bi bi-envelope"></i>
                                            </span>
                                            <input type="email"
                                                class="form-control border-start-0 ps-0 @error('email') is-invalid @enderror"
                                                id="email" name="email" placeholder="john@example.com" required>
                                        </div>
                                        @error('email')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Subject -->
                                    <div class="col-12">
                                        <label for="subject" class="form-label fw-semibold">Subject <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0">
                                                <i class="bi bi-chat-left-text"></i>
                                            </span>
                                            <select class="form-select border-start-0 ps-0 @error('subject') is-invalid @enderror"
                                                id="subject" name="subject" required>
                                                <option value="" selected disabled>Select a subject</option>
                                                <option value="course-inquiry">Course Inquiry</option>
                                                <option value="become-instructor">Become an Instructor</option>
                                                <option value="technical-support">Technical Support</option>
                                                <option value="billing">Billing & Payments</option>
                                                <option value="partnership">Business Partnership</option>
                                                <option value="other">Other</option>
                                            </select>
                                        </div>
                                        @error('subject')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                    </div>

                                    <!-- Message -->
                                    <div class="col-12">
                                        <label for="message" class="form-label fw-semibold">Your Message <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text border-end-0 align-items-start pt-2">
                                                <i class="bi bi-pencil-square"></i>
                                            </span>
                                            <textarea class="form-control border-start-0 ps-0 @error('message') is-invalid @enderror"
                                                id="message" name="message" rows="5" maxlength="500"
                                                placeholder="Tell us how we can help you..." required></textarea>
                                        </div>
                                        @error('message')
                                            <div class="invalid-feedback d-block">{{ $message }}</div>
                                        @enderror
                                        <div class="form-text text-end char-normal">
                                            <span id="charCount">0</span> / 500 characters
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="col-12 mt-4">
                                        <button type="submit" class="btn btn-primary btn-lg w-100 submit-btn"
                                            id="submitBtn">
                                            <span class="btn-text">Send Message</span>
                                            <span class="btn-icon"><i class="bi bi-send-fill"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FAQ Teaser -->
        <section class="faq-teaser py-5">
            <div class="container text-center">
                <h3 class="fw-bold mb-3">Frequently Asked Questions</h3>
                <p class="opacity-75 mb-4">Can't find the answer you're looking for? Check out our comprehensive FAQ
                    section.</p>
                <a href="#" class="btn btn-outline-primary">Visit FAQ Page</a>
            </div>
        </section>
    </main>

    @push('js')
        <script src="{{ asset('js/contact.js') }}"></script>
    @endpush
@endsection