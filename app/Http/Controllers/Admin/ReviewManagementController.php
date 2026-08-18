<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ReviewManagementController extends Controller
{
    public function index()
    {
        return view('admin.review-management');
    }
    
    public function approve($id)
    {
        // Approve review logic
    }
    
    public function destroy($id)
    {
        // Delete review logic
    }
}
