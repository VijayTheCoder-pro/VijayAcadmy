@extends('admin.admin-layout.layout')
@section('title', 'Category Management')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/category-management.css') }}">
@endpush

@section('content')

<div id="admin-navbar"></div>
<div class="admin-wrapper">
    <div class="container py-5">
        <div class="row g-4">

            <div class="col-12">
                <div class="d-flex flex-column flex-md-row justify-content-between align-items-start gap-3 mb-4">
                    <div>
                        <h2 class="fw-bold text-white">Category Management</h2>
                        <p class="text-secondary">Organize course categories and learning paths.</p>
                    </div>
                    <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                        + New Category
                    </button>
                </div>
            </div>

            {{-- Flash message example - session ready hone par ye dikhega --}}
            <div class="col-12">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert" id="flashMessage">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm" role="alert" id="flashMessage">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
            </div>

            {{-- Category table --}}
            <div class="col-12">
                <div class="bg-body-tertiary rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold mb-3">All Categories</h5>
                    <div class="table-responsive category-table-wrapper">
                        <table class="table align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>No.</th>
                                    <th>Category Name</th>
                                    <th>Courses</th>
                                    <th class="text-end">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Web Development</td>
                                    <td>104</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal1">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="Pehle is category ke courses hatao ya move karo">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>2</td>
                                    <td>Design</td>
                                    <td>78</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal2">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="Pehle is category ke courses hatao ya move karo">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>3</td>
                                    <td>Business</td>
                                    <td>55</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal3">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-secondary" disabled
                                                title="Pehle is category ke courses hatao ya move karo">
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>4</td>
                                    <td>Game Development</td>
                                    <td>0</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal4">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-btn">Delete</button>
                                    </td>
                                </tr>
                                <tr>
                                    <td>5</td>
                                    <td>App Development</td>
                                    <td>0</td>
                                    <td class="text-end">
                                        <button type="button" class="btn btn-sm btn-outline-primary me-2"
                                                data-bs-toggle="modal" data-bs-target="#editCategoryModal5">
                                            Edit
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger delete-btn">Delete</button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

{{-- Add Category Modal --}}
<div class="modal fade" id="addCategoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control"
                               placeholder="e.g. Game Development, App Development" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Save Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Edit Category Modal example - 1 per category, static for now --}}
<div class="modal fade" id="editCategoryModal1" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="Web Development" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCategoryModal2" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="Design" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCategoryModal3" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="Business" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCategoryModal4" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="Game Development" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="editCategoryModal5" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <form action="#" method="POST">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Category Name</label>
                        <input type="text" name="name" class="form-control" value="App Development" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update Category</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="{{ asset('assets/js/category-management.js') }}"></script>
@endpush