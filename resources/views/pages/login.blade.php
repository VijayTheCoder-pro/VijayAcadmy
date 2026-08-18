@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
@endpush
@section('title','Home page')
    
@section('content')
    {{-- <link rel="stylesheet" href="css/login.css"> --}}
    <div id="navbar-container"></div>
    <main class="page-content">
<section class="auth-section py-5 bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="card border-0 shadow-sm rounded-4 p-4">
                    <div class="card-body">
                        <h2 class="fw-bold mb-3">Student Login</h2>
                        <p class="text-secondary mb-4">Access your learning dashboard and continue your courses.</p>
                        <form>
                            <div class="mb-3">
                                <label class="form-label">Email address</label>
                                <input type="email" class="form-control" placeholder="you@example.com">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Password</label>
                                <input type="password" class="form-control" placeholder="Password">
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="rememberCheck">
                                    <label class="form-check-label" for="rememberCheck">Remember me</label>
                                </div>
                                <a href="#" class="text-primary">Forgot password?</a>
                            </div>
                            <button type="button" class="btn btn-primary w-100">Login</button>
                        </form>
                        <p class="text-center text-secondary mt-4">New to VijayAcademy? <a href="{{' /register '}}">Create an account</a></p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
</main>
@push('js')
<script src="js/login.js"></script>
    
@endpush    
@endsection