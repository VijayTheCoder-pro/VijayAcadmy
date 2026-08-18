@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/register.css') }}">
@endpush
@section('title','Registration page')
    
@section('content')
    <div id="navbar-container"></div>
    <main class="page-content">
<section class="auth-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="card-body">
                        <h2 class="fw-bold mb-3">Create your student account</h2>
                        <p class="text-secondary mb-4">Join VijayAcademy and unlock premium course content.</p>
                        <form id="register-form" novalidate>
                            <div class="mb-3">
                                <label for="profile-photo" class="form-label">Profile photo</label>
                                <input id="profile-photo" type="file" class="form-control" accept="image/*">
                            </div>
                            <div class="mb-3">
                                <label for="full-name" class="form-label">Full name</label>
                                <input id="full-name" type="text" class="form-control" placeholder="Your name" required>
                            </div>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email address</label>
                                <input id="email" type="email" class="form-control" placeholder="you@example.com" required>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="password" class="form-label">Password</label>
                                    <input id="password" type="password" class="form-control" placeholder="Create a password" minlength="6" required>
                                </div>
                                <div class="col-md-6">
                                    <label for="confirm-password" class="form-label">Confirm password</label>
                                    <input id="confirm-password" type="password" class="form-control" placeholder="Repeat your password" minlength="6" required>
                                </div>
                            </div>
                            <div class="mb-3 mt-3">
                                <label for="address" class="form-label">Address</label>
                                <textarea id="address" class="form-control" rows="3" placeholder="Street, building, landmark" required></textarea>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label for="city" class="form-label">City</label>
                                    <select id="city" class="form-select" required>
                                        <option value="">Choose city</option>
                                        <option>New York</option>
                                        <option>Los Angeles</option>
                                        <option>Chicago</option>
                                        <option>Houston</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="state" class="form-label">State</label>
                                    <select id="state" class="form-select" required>
                                        <option value="">Choose state</option>
                                        <option>California</option>
                                        <option>Texas</option>
                                        <option>Florida</option>
                                        <option>New York</option>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label for="country" class="form-label">Country</label>
                                    <select id="country" class="form-select" required>
                                        <option value="">Choose country</option>
                                        <option>United States</option>
                                        <option>Canada</option>
                                        <option>United Kingdom</option>
                                        <option>Australia</option>
                                    </select>
                                </div>
                            </div>
                            <button id="register-button" type="button" class="btn btn-primary w-100 mt-4">Register</button>
                        </form>
                        <p class="text-center text-secondary mt-4">Already registered? <a href="{{" /login "}}">Login now</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>
@push('js')
    
<script src="js/register.js"></script>
@endpush
@endsection