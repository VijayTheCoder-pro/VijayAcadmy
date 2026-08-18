<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class YourCoursesController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('pages.your-courses');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\your_courses  $your_courses
     * @return \Illuminate\Http\Response
     */
    public function show(your_courses $your_courses)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\your_courses  $your_courses
     * @return \Illuminate\Http\Response
     */
    public function edit(your_courses $your_courses)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\your_courses  $your_courses
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, your_courses $your_courses)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\your_courses  $your_courses
     * @return \Illuminate\Http\Response
     */
    public function destroy(your_courses $your_courses)
    {
        //
    }
}
