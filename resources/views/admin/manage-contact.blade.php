@extends('admin.admin-layout.layout')
@section('title', 'Manage Contacts')

@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/admin-manage-contact.css') }}">
@endpush

@section('content')

    <body class="admin-area">
        <div id="admin-navbar"></div>

        <div class="admin-wrapper">
            <div class="container py-5">
                <div class="row g-4">

                    <!-- Page Header -->
                    <div class="col-12">
                        <div
                            class="page-header d-flex flex-column flex-md-row justify-content-between align-items-start gap-3">
                            <div>
                                <h2 class="fw-bold text-white">Manage Contacts</h2>
                                <p class="text-secondary mb-0">View, respond to, and manage all user contact submissions.
                                </p>
                            </div>
                            <div class="d-flex gap-2">
                                <button class="btn btn-outline-light" id="exportBtn">
                                    <i class="bi bi-download me-1"></i> Export
                                </button>
                                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#composeModal">
                                    <i class="bi bi-envelope-plus me-1"></i> Compose
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Stat Cards -->
                    <div class="col-md-6 col-xl-3">
                        <div
                            class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-primary">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-uppercase text-secondary small mb-1">Total Messages</h6>
                                    <h3 class="fw-bold mb-0" id="totalCount">{{ count($data) }}</h3>
                                </div>
                                <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                    <i class="bi bi-envelope fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-xl-3">
                        <div
                            class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-info">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6 class="text-uppercase text-secondary small mb-1">This Month</h6>
                                    <h3 class="fw-bold mb-0" id="monthCount">186</h3>
                                </div>
                                <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 p-2">
                                    <i class="bi bi-calendar-check fs-4"></i>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Filters & Search -->
                    <div class="col-12">
                        <div class="card rounded-4 bg-white shadow-sm p-4 border-0">
                            <div class="row g-3 align-items-end">
                                <div class="col-md-5">
                                    <label class="form-label fw-semibold text-secondary small">Search</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light border-end-0"><i
                                                class="bi bi-search text-muted"></i></span>
                                        <input type="text" class="form-control border-start-0 ps-0" id="searchInput"
                                            placeholder="Search by name, email or subject...">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label fw-semibold text-secondary small">Subject</label>
                                    <select class="form-select" id="subjectFilter">
                                        <option value="all">All Subjects</option>
                                        <option value="course-inquiry">Course Inquiry</option>
                                        <option value="become-instructor">Become Instructor</option>
                                        <option value="technical-support">Technical Support</option>
                                        <option value="billing">Billing</option>
                                        <option value="partnership">Partnership</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>
                                <div class="col-md-1">
                                    <button class="btn btn-outline-secondary w-100" id="resetFilters" title="Reset Filters">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Contacts Table -->
                    <div class="col-12">
                        <div class="card rounded-4 bg-white shadow-sm border-0 overflow-hidden">
                            <div
                                class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                                <h5 class="fw-bold mb-0">Contact Messages</h5>
                                <span class="badge bg-primary" id="showingCount">5 entries</span>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0 align-middle" id="contactsTable">
                                    <thead class="bg-light">
                                        <tr class="text-secondary small text-uppercase">
                                            <th class="border-0 fw-semibold ps-4">Sender</th>
                                            <th class="border-0 fw-semibold">Subject</th>
                                            <th class="border-0 fw-semibold">Message</th>
                                            <th class="border-0 fw-semibold">Date</th>
                                            <th class="border-0 fw-semibold text-center pe-4" style="width: 140px;">Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody id="contactsTableBody">
                                        @foreach ($data as $row)
                                            <tr data-id="{{ $row->id }}" class="contact-row">
                                                <td class="ps-4">
                                                    <div class="d-flex align-items-center gap-3">
                                                        <div class="avatar-circle bg-primary text-white fw-bold">
                                                            {{ strtoupper(substr($row->fullname, 0, 1) . substr(strrchr($row->fullname, ' '), 1, 1)) }}
                                                        </div>
                                                        <div>
                                                            <div class="fw-semibold">{{ $row->fullname }}</div>
                                                            <div class="small text-secondary">{{ $row->email }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge bg-info-subtle text-info">{{ $row->subject }}</span>
                                                </td>
                                                <td>
                                                    <div class="text-truncate" style="max-width: 250px;">
                                                        {{ $row->message }}
                                                    </div>
                                                </td>
                                                <td>
                                                    <div class="small text-secondary">{{ $row->created_at->format('Y-m-d') }}</div>
                                                    <div class="small text-muted">{{ $row->created_at->format('h:i A') }}</div>
                                                </td>
                                                <td class="text-center pe-4">
                                                    <div class="action-btns">
                                                        <button class="btn btn-sm btn-view"
                                                            id="viewmodel{{ $row->id }}"
                                                            onclick="viewMessage({{ $row->id }})"
                                                            title="View Message">
                                                            <i class="bi bi-eye-fill"></i>
                                                        </button>
                                                        <button class="btn btn-sm btn-delete" onclick="confirmDelete({{ $row->id }})"
                                                            title="Delete Message">
                                                            <i class="bi bi-trash-fill"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            {{-- <div class="card-footer bg-white border-top py-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="small text-secondary">Showing 1-5 of 1,248 entries</span>
                                    <nav>
                                        <ul class="pagination pagination-sm mb-0">
                                            <li class="page-item disabled"><a class="page-link"
                                                    href="#">Previous</a></li>
                                            <li class="page-item active"><a class="page-link" href="#">1</a></li>
                                            <li class="page-item"><a class="page-link" href="#">2</a></li>
                                            <li class="page-item"><a class="page-link" href="#">3</a></li>
                                            <li class="page-item"><a class="page-link" href="#">Next</a></li>
                                        </ul>
                                    </nav>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @foreach ($data as $row)
            <!-- View Message Modal -->
        <div class="modal fade" id="viewModal{{ $row->id }}" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered modal-lg">
                <div class="modal-content rounded-4 border-0">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Message Details</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body pt-4">
                        <div class="d-flex align-items-center gap-3 mb-4">
                            <div class="avatar-circle bg-primary text-white fw-bold fs-5" id="modalAvatar">RS</div>
                            <div>
                                <h6 class="fw-bold mb-1" id="modalName">{{ $row->fullname }}</h6>
                                <div class="small text-secondary" id="modalEmail">{{ $row->email }}</div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-secondary">Subject</label>
                                    <div class="p-3 bg-light rounded-3" id="modalSubject">{{ $row->subject }}</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold small text-secondary">Message</label>
                                    <div class="p-3 bg-light rounded-3" id="modalMessage" style="min-height: 120px;">
                                        {{ $row->message }}
                                    </div>
                                </div>
                                <div class="small text-secondary text-end" id="modalDate">{{ date('Y-m-d  h:i A') }}</div>
                            </div>
                            {{-- <div class="modal-footer border-top-0">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" onclick="replyFromModal()"><i
                                        class="bi bi-reply me-1"></i>Reply</button>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>

                <!-- Reply Modal -->
                <div class="modal fade" id="replyModal{{ $row->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content rounded-4 border-0">
                            <div class="modal-header border-bottom-0 pb-0">
                                <h5 class="modal-title fw-bold">Reply to Message</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body pt-4">
                                <div class="d-flex align-items-center gap-3 mb-4 p-3 bg-light rounded-3">
                                    <div class="avatar-circle bg-primary text-white fw-bold" id="replyAvatar">RS</div>
                                    <div>
                                        <div class="fw-semibold" id="replyName">Riya Sharma</div>
                                        <div class="small text-secondary" id="replyEmail">riya.sharma@email.com</div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Your Reply</label>
                                    <textarea class="form-control" rows="6" placeholder="Type your response here..." id="replyText"></textarea>
                                </div>
                            </div>
                            <div class="modal-footer border-top-0">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                                <button type="button" class="btn btn-primary" id="sendReplyBtn"><i
                                        class="bi bi-send me-1"></i>Send Reply</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- SweetAlert Style Delete Confirmation Modal -->
                <div class="sweetalert-overlay" id="deleteOverlay{{ $row->id }}">
                    <div class="sweetalert-box">
                        <div class="sweetalert-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <h3 class="sweetalert-title">Are you sure?</h3>
                        <p class="sweetalert-text">You won't be able to revert this! The message will be permanently
                            deleted.</p>
                        <div class="sweetalert-actions">
                            <button class="btn sweetalert-cancel" onclick="closeDeleteModal()">Cancel</button>
                            <button class="btn sweetalert-confirm" id="confirmDeleteBtn">Yes, Delete it!</button>
                        </div>
                    </div>
                </div>
                @endforeach

            @endsection

            @push('js')
                <script src="{{ asset('assets/js/admin-manage-contact.js') }}"></script>
            @endpush
