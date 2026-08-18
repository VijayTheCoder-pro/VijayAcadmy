<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminLoginController extends Controller
{
    public function index()
    {
        return view('admin.admin-login');
    }
    
    public function store(Request $request)
    {
        // Login logic will be implemented here
    }
    
    public function logout()
    {
        // Logout logic will be implemented here
    }
}
