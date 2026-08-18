@extends('master_layout.layout')
@push('css')
    <link rel="stylesheet" href="{{ asset('css/wishlist.css') }}">
@endpush
@section('title', 'Wish list')

@section('content')

    <body class="student-area">
        <div id="navbar-container"></div>
        <section class="student-layout py-4">
            <div class="container">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold">Wishlist</h2>
                        <p class="text-secondary">Courses you saved to explore later.</p>
                    </div>
                    <a href="{{' /courses '}}" class="btn btn-primary">Browse courses</a>
                </div>
                <div class="row g-4">
                    <div class="col-12">
                        <div class="card rounded-4 shadow-sm overflow-hidden">
                            <div class="table-responsive">
                                <table class="table mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th>Course</th>
                                            <th>Category</th>
                                            <th>Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Deep Learning Fundamentals</td>
                                            <td>AI</td>
                                            <td><span class="badge bg-secondary">Saved</span></td>
                                            <td><a href="{{' /course-details '}}"
                                                    class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>C++ Programming from Scratch</td>
                                            <td>Programming</td>
                                            <td><span class="badge bg-secondary">Saved</span></td>
                                            <td><a href="{{' /course-details '}}"
                                                    class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>Web Designer Essentials</td>
                                            <td>Design</td>
                                            <td><span class="badge bg-secondary">Saved</span></td>
                                            <td><a href="{{' /course-details '}}"
                                                    class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                        <tr>
                                            <td>Project Management Essentials</td>
                                            <td>Business</td>
                                            <td><span class="badge bg-secondary">Saved</span></td>
                                            <td><a href="{{' /course-details '}}"
                                                    class="btn btn-sm btn-outline-primary">View</a></td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
@endsection
@push('js')
        <script src="js/wishlist.js"></script>
@endpush
