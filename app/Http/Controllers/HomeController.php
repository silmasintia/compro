<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;
use App\Models\Profile;
use App\Models\Service;
use App\Models\HeroSlider;
use App\Models\Reason;
use App\Models\Slider;
use App\Models\Testimonial;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::firstOrCreate([]);
        $services = Service::all();
        $reasons = Reason::where('is_active', true)->orderBy('order')->get();
        $testimonials = Testimonial::where('is_active', true)->get();
        $faqs = Faq::all();
        $sliders = Slider::where('is_active', true)->orderBy('order')->get();
        
        return view('home', compact(
            'profile', 
            'services', 
            'reasons', 
            'testimonials', 
            'faqs',
            'sliders'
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
