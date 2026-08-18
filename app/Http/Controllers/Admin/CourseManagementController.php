<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CourseManagementController extends Controller
{
    public function index()
    {
        return view('admin.course-management');
    }
    
    public function create()
    {
        // Course creation form
    }
    
    public function store(Request $request)
    {
        // Store course logic
    }
    
    public function edit($id)
    {
        // Edit course form
    }
    
    public function update(Request $request, $id)
    {
        // Update course logic
    }
    
    public function destroy($id)
    {
        // Delete course logic
    }
}
