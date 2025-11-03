<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Profile;

class ProfileAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $profile = Profile::first();
        return view('admin.profile', compact('profile'));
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
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request)
    {
        $profile = Profile::first();

        $request->validate([
            'company_name' => 'required|string|max:255',
            'about' => 'nullable|string',
            'address' => 'nullable|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:2048',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:1024',
        ]);

        $profile = Profile::firstOrNew(['id' => 1]);
        $profile->fill($request->only(['company_name', 'about', 'address', 'email', 'phone']));

        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image && Storage::exists($profile->hero_image)) {
                Storage::delete($profile->hero_image);
            }
            $profile->hero_image = $request->file('hero_image')->store('profiles');
        }

        if ($request->hasFile('logo')) {
            if ($profile->logo && Storage::exists($profile->logo)) {
                Storage::delete($profile->logo);
            }
            $profile->logo = $request->file('logo')->store('profiles');
        }

        $profile->save();

        return redirect()->route('admin.profile.index')->with('success', 'Profile updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
