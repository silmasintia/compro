<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Reason;

class ReasonAdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reasons = Reason::orderBy('order')->get();
        $maxOrder = Reason::max('order') ?? 0;
        return view('admin.reason', compact('reasons', 'maxOrder'));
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
        $validated = $request->validate([
            'title'       => 'required|string|max:255',
            'subtitle'    => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon'        => 'nullable|string|max:100',
            'order'       => 'nullable|integer|min:1', 
            'is_active'   => 'nullable',
        ]);

        if (!isset($validated['order'])) {
        $maxOrder = Reason::max('order') ?? 0;
        $validated['order'] = $maxOrder + 1;
    }

        $validated['is_active'] = true;

        Reason::create($validated);

        return redirect()->route('admin.reason.index')->with('success', 'Reason created successfully!');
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
     
        $reason = Reason::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string|max:255',
            'order' => 'nullable|integer|min:1',
            'is_active' => 'nullable|boolean',
        ]);

        $data = $request->all();

        if (empty($data['order'])) {
            $data['order'] = (Reason::max('order') ?? 0) + 1;
        }

        $reason->update($data);

        return redirect()->route('admin.reason.index')->with('success', 'Reason updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $reason = Reason::findOrFail($id);

        $reason->delete();

        return redirect()->route('admin.reason.index')->with('success', 'Reason deleted successfully!');
    }
}