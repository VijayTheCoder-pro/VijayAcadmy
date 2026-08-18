@extends('master_layout.layout')
@push('css')
    
    <link rel="stylesheet" href="{{ asset('css/settings.css') }}">
@endpush
@section('title','Settings')
    
@section('content')
<body class="student-area">
    <div id="navbar-container"></div>
    <section class="student-layout py-4">
<div class="container">
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card rounded-4 shadow-sm p-4 bg-white">
                <h4 class="fw-bold mb-3">Account Settings</h4>
                <form>
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <input type="text" class="form-control" value="Vijay Kumar">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" class="form-control" value="vijay@example.com">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Language</label>
                        <select class="form-select">
                            <option selected>English</option>
                            <option>Hindi</option>
                            <option>Spanish</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-primary">Save Changes</button>
                </form>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card rounded-4 shadow-sm p-4 bg-white">
                <h5 class="fw-bold mb-3">Notifications</h5>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="emailAlerts" checked>
                    <label class="form-check-label" for="emailAlerts">Email alerts</label>
                </div>
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" id="courseUpdates" checked>
                    <label class="form-check-label" for="courseUpdates">Course updates</label>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" id="monthlySummary">
                    <label class="form-check-label" for="monthlySummary">Monthly summary</label>
                </div>
            </div>
        </div>
    </div>
</div>
</section>
@endsection
@push('js')
    
<script src="js/settings.js"></script>
@endpush
