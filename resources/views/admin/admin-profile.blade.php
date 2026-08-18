<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Profile</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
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
        }
        
        .admin-navbar a {
            color: white;
            text-decoration: none;
            margin-left: 1.5rem;
        }
        
        .admin-container {
            padding: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .profile-card {
            background: white;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        
        .profile-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        
        .profile-avatar {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 3rem;
            margin: 0 auto 1rem;
        }
        
        .profile-header h1 {
            color: #667eea;
            margin-bottom: 0.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            color: #333;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control {
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 0.75rem;
        }
        
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 0.75rem 2rem;
            border-radius: 8px;
            cursor: pointer;
            transition: transform 0.3s;
        }
        
        .btn-save:hover {
            transform: translateY(-2px);
            color: white;
        }
        
        .footer-text {
            text-align: center;
            color: rgba(255, 255, 255, 0.8);
            padding: 2rem;
        }
    </style>
</head>
<body>
    <div class="admin-navbar">
        <h4 style="margin: 0;"><i class="bi bi-speedometer2"></i> Admin Panel</h4>
        <div>
            <a href="/admin/dashboard">Dashboard</a>
            <a href="/admin/logout">Logout</a>
        </div>
    </div>
    
    <div class="admin-container">
        <div class="profile-card">
            <div class="profile-header">
                <div class="profile-avatar">
                    <i class="bi bi-person"></i>
                </div>
                <h1>Admin Profile</h1>
                <p class="text-muted">Update your profile information</p>
            </div>
            
            <form method="POST" action="/admin/profile/update">
                <div class="form-group">
                    <label><i class="bi bi-person"></i> Name</label>
                    <input type="text" class="form-control" name="name" value="{{ $admin->name ?? 'Admin' }}" required>
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-envelope"></i> Email</label>
                    <input type="email" class="form-control" name="email" value="{{ $admin->email ?? '' }}" required>
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-telephone"></i> Phone</label>
                    <input type="tel" class="form-control" name="phone" value="{{ $admin->phone ?? '' }}">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-lock"></i> New Password (Leave blank to keep current)</label>
                    <input type="password" class="form-control" name="password" placeholder="Enter new password">
                </div>
                
                <div class="form-group">
                    <label><i class="bi bi-lock-check"></i> Confirm Password</label>
                    <input type="password" class="form-control" name="password_confirmation" placeholder="Confirm password">
                </div>
                
                <button type="submit" class="btn-save w-100">
                    <i class="bi bi-check-circle"></i> Save Changes
                </button>
            </form>
        </div>
    </div>
    
    <div class="footer-text">
        <p>&copy; 2026 Admin Profile. All rights reserved.</p>
    </div>
    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card rounded-4 bg-white shadow-sm p-4">
                <div class="text-center mb-4">
                    <div class="avatar-large rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center mb-3">A</div>
                    <h4 class="fw-bold">Admin Neha</h4>
                    <p class="text-secondary">Platform administrator</p>
                </div>
                <p class="text-secondary">Responsible for governance, quality control, and admin operations across VijayAcademy.</p>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card rounded-4 bg-white shadow-sm p-4">
                <h4 class="fw-bold mb-3">Admin Details</h4>
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><strong>Email</strong><p class="text-secondary mb-0">admin@vijayacademy.com</p></div>
                    <div class="col-md-6"><strong>Phone</strong><p class="text-secondary mb-0">+91 98765 43210</p></div>
                    <div class="col-md-6"><strong>Role</strong><p class="text-secondary mb-0">Super Admin</p></div>
                    <div class="col-md-6"><strong>Member since</strong><p class="text-secondary mb-0">2023</p></div>
                </div>
                <h5 class="fw-bold">Recent actions</h5>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item">Approved new course proposals</li>
                    <li class="list-group-item">Reviewed pending user requests</li>
                    <li class="list-group-item">Updated category structure</li>
                </ul>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
@push('js')
    
<script src="{{asset('/assets/js/admin-profile.js')}}"></script>
@endpush
