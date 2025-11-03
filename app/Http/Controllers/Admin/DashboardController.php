<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use App\Models\Faq;
use App\Models\Service;
use App\Models\Profile;
use App\Models\Slider;
use App\Models\Reason;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $latestTestimonials = Testimonial::latest()->take(5)->get();
        $latestFaqs = Faq::latest()->take(5)->get();
        $latestServices = Service::latest()->take(5)->get();
        $latestSliders = Slider::latest()->take(5)->get();
        
        return view('admin.dashboard', compact(
            'latestTestimonials', 
            'latestFaqs', 
            'latestServices',
            'latestSliders'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}