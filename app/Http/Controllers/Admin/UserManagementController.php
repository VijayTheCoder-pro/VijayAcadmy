<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index()
    {
        return view('admin.user-management');
    }
    
    public function show($id)
    {
        // Show user details
    }
    
    public function destroy($id)
    {
        // Delete user logic
    }
}
