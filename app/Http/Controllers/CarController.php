<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class CarController extends Controller
{
    public function index()
    {
        $cars = Car::all();
        return view('cars.index', compact('cars'));
    }

    public function show(Car $car)
    {
        return view('cars.show', compact('car'));
    }

    public function create()
    {
        $mfs = \App\Models\Mf::all();
        return view('cars.create', compact('mfs'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'produced_on' => 'required|date',
            'mf_id' => 'required|exists:mfs,id',
        ]);
        
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('cars', 'public');
            $validated['image'] = $imagePath;
        } else {
            // Add fake image just for aesthetic purpose as fallback
            $validated['image'] = 'https://images.unsplash.com/photo-1494976388531-d1058494cdd8?auto=format&fit=crop&q=80&w=1200';
        }

        Car::create($validated);

        return redirect()->route('cars.index')->with('success', 'Thêm xe mới thành công!');
    }

    public function edit(Car $car)
    {
        $mfs = \App\Models\Mf::all();
        return view('cars.edit', compact('car', 'mfs'));
    }

    public function update(Request $request, Car $car)
    {
        $validated = $request->validate([
            'description' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'produced_on' => 'required|date',
            'mf_id' => 'required|exists:mfs,id',
        ]);

        if ($request->hasFile('image')) {
            if ($car->image && !str_starts_with($car->image, 'http')) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($car->image);
            }
            $imagePath = $request->file('image')->store('cars', 'public');
            $validated['image'] = $imagePath;
        }

        $car->update($validated);

        return redirect()->route('cars.index')->with('success', 'Cập nhật thông tin xe thành công!');
    }

    public function destroy(Car $car)
    {
        $car->delete();
        return redirect()->route('cars.index')->with('success', 'Đã xoá xe thành công!');
    }
}
