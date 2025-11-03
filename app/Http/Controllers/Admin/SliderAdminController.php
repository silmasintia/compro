<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Slider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
class SliderAdminController extends Controller
{
     public function index()
    {
        $sliders = Slider::orderBy('order')->get();
        $maxOrder = Slider::max('order') ?? 0; 
        return view('admin.sliders', compact('sliders', 'maxOrder'));
    }
    
    public function create()
    {
       
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:191',
            'image' => 'required|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'is_active' => 'sometimes|boolean',
            'order' => 'nullable|integer',
        ]);
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('sliders', 'public');
        }
        
        if (!isset($data['order']) || is_null($data['order'])) {
            $maxOrder = Slider::max('order');
            $data['order'] = $maxOrder ? $maxOrder + 1 : 1;
        }
        
        Slider::create($data);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider created successfully!');
    }
    public function edit(Slider $slider)
    {
       
    }
    public function update(Request $request, Slider $slider)
    {
        $data = $request->validate([
            'title' => 'nullable|string|max:191',
            'description' => 'nullable|string',
            'button_text' => 'nullable|string|max:100',
            'button_url' => 'nullable|string|max:191',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
            'is_active' => 'sometimes|boolean',
            'order' => 'nullable|integer',
        ]);
        
        if ($request->hasFile('image')) {
            if ($slider->image) {
                Storage::disk('public')->delete($slider->image);
            }
            $data['image'] = $request->file('image')->store('sliders', 'public');
        }
        
        if (!isset($data['order']) || is_null($data['order'])) {
            $data['order'] = $slider->order;
        }
        
        $slider->update($data);
        return redirect()->route('admin.sliders.index')->with('success', 'Slider updated successfully!');
    }
    public function destroy(Slider $slider)
    {
        if ($slider->image) {
            Storage::disk('public')->delete($slider->image);
        }
        $slider->delete();
        return redirect()->route('admin.sliders.index')->with('success', 'Slider deleted successfully!');
    }
}