<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-navbar {
            background: rgba(0, 0, 0, 0.8);
            padding: 1rem 2rem;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
        }
        
        .admin-navbar a {
            color: white;
            text-decoration: none;
            transition: color 0.3s;
            margin-left: 1.5rem;
        }
        
        .admin-navbar a:hover {
            color: #667eea;
        }
        
        .admin-container {
            padding: 2rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .dashboard-header {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .dashboard-header h1 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s;
            border-left: 4px solid #667eea;
        }
        
        .stat-card:hover {
            transform: translateY(-5px);
        }
        
        .stat-icon {
            font-size: 2rem;
            margin-bottom: 1rem;
        }
        
        .stat-number {
            font-size: 2rem;
            font-weight: bold;
            color: #333;
            margin-bottom: 0.5rem;
        }
        
        .stat-label {
            color: #666;
            font-size: 0.95rem;
        }
        
        .management-section {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        
        .management-section h3 {
            color: #667eea;
            margin-bottom: 1.5rem;
        }
        
        .management-links {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
        }
        
        .management-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 1rem;
            background: #f8f9fa;
            border-radius: 8px;
            text-decoration: none;
            color: #333;
            transition: all 0.3s;
            border-left: 4px solid #667eea;
        }
        
        .management-link:hover {
            background: #667eea;
            color: white;
            transform: translateX(5px);
        }
        
        .footer-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            padding: 2rem;
        }
    </style>
</head>
<body>
    <!-- Admin Navbar -->
    <div class="admin-navbar">
        <h4 style="margin: 0;">
            <i class="bi bi-speedometer2"></i>
            Admin Panel
        </h4>
        <div>
            <a href="/">Back to Site</a>
            <a href="/admin/logout">Logout</a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="admin-container">
        <!-- Dashboard Header -->
        <div class="dashboard-header">
            <h1><i class="bi bi-speedometer2"></i> Dashboard</h1>
            <p>Welcome! Platform overview and management tools.</p>
        </div>
        
        <!-- Statistics Cards -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="color: #667eea;">
                    <i class="bi bi-book"></i>
                </div>
                <div class="stat-number">{{ $courses_count ?? 0 }}</div>
                <div class="stat-label">Total Courses</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #f093fb;">
                    <i class="bi bi-people"></i>
                </div>
                <div class="stat-number">{{ $users_count ?? 0 }}</div>
                <div class="stat-label">Total Users</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #4facfe;">
                    <i class="bi bi-star"></i>
                </div>
                <div class="stat-number">{{ $reviews_count ?? 0 }}</div>
                <div class="stat-label">Reviews</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon" style="color: #fa709a;">
                    <i class="bi bi-envelope"></i>
                </div>
                <div class="stat-number">{{ $contacts_count ?? 0 }}</div>
                <div class="stat-label">Messages</div>
            </div>
        </div>
        
        <!-- Management Section -->
        <div class="management-section">
            <h3><i class="bi bi-gear"></i> Management Tools</h3>
            <div class="management-links">
                <a href="/course-management" class="management-link">
                    <i class="bi bi-book"></i>
                    <span>Courses</span>
                </a>
                <a href="/user-management" class="management-link">
                    <i class="bi bi-people"></i>
                    <span>Users</span>
                </a>
                <a href="/category-management" class="management-link">
                    <i class="bi bi-tags"></i>
                    <span>Categories</span>
                </a>
                <a href="/review-management" class="management-link">
                    <i class="bi bi-chat-left-text"></i>
                    <span>Reviews</span>
                </a>
                <a href="/manage-contact" class="management-link">
                    <i class="bi bi-envelope"></i>
                    <span>Messages</span>
                </a>
                <a href="/admin/profile" class="management-link">
                    <i class="bi bi-person"></i>
                    <span>Profile</span>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Footer -->
    <div class="footer-text">
        <p>&copy; 2026 Admin Dashboard. All rights reserved.</p>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/js/bootstrap.bundle.min.js"></script>

                <div class="col-md-6 col-xl-3">
                    <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-primary">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-uppercase text-secondary small mb-1">Total Courses</h6>
                                <h3 class="fw-bold mb-0">124</h3>
                            </div>
                            <div class="stat-icon bg-primary bg-opacity-10 text-primary rounded-3 p-2">
                                <i class="bi bi-journal-bookmark fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-success">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-uppercase text-secondary small mb-1">Active Students</h6>
                                <h3 class="fw-bold mb-0">5,482</h3>
                            </div>
                            <div class="stat-icon bg-success bg-opacity-10 text-success rounded-3 p-2">
                                <i class="bi bi-people fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-info">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-uppercase text-secondary small mb-1">New Enrollments</h6>
                                <h3 class="fw-bold mb-0">312</h3>
                            </div>
                            <div class="stat-icon bg-info bg-opacity-10 text-info rounded-3 p-2">
                                <i class="bi bi-person-plus fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6 col-xl-3">
                    <div class="admin-card p-4 rounded-4 bg-white text-dark shadow-sm border-start border-4 border-warning">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <h6 class="text-uppercase text-secondary small mb-1">Pending Reviews</h6>
                                <h3 class="fw-bold mb-0">48</h3>
                            </div>
                            <div class="stat-icon bg-warning bg-opacity-10 text-warning rounded-3 p-2">
                                <i class="bi bi-hourglass-split fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card rounded-4 bg-white shadow-sm p-4 border-0">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h5 class="fw-bold mb-0">Recent Activity</h5>
                            <a href="user-management.html" class="text-primary text-decoration-none small fw-semibold">
                                View all <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle">
                                <thead>
                                    <tr class="text-secondary small text-uppercase">
                                        <th class="border-0 fw-semibold">User</th>
                                        <th class="border-0 fw-semibold">Action</th>
                                        <th class="border-0 fw-semibold">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-primary text-white">RS</div>
                                                <span class="fw-medium">Riya Sharma</span>
                                            </div>
                                        </td>
                                        <td class="text-secondary">Enrolled in UI / UX Design</td>
                                        <td><span class="badge rounded-pill bg-success-subtle text-success px-3 py-2">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-warning text-white">RS</div>
                                                <span class="fw-medium">Rohan Singh</span>
                                            </div>
                                        </td>
                                        <td class="text-secondary">Submitted review request</td>
                                        <td><span class="badge rounded-pill bg-warning-subtle text-warning px-3 py-2">Review</span></td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center gap-2">
                                                <div class="avatar-circle bg-info text-white">AP</div>
                                                <span class="fw-medium">Anita Patel</span>
                                            </div>
                                        </td>
                                        <td class="text-secondary">Created new course draft</td>
                                        <td><span class="badge rounded-pill bg-info-subtle text-info px-3 py-2">Draft</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endsection
    @push('js')
        <script src="{{ asset('/assets/js/admin-dashboard.js') }}"></script>
    @endpush