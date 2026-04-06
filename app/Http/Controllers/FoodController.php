<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FoodController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $foods = \App\Models\Food::all();
        $categories = $foods->groupBy('category');
        return view('foods.index', compact('categories'));
    }

    public function create()
    {
        return view('foods.create');
    }

    public function store(\App\Http\Requests\StoreFoodRequest $request)
    {
        \App\Models\Food::create($request->validated());
        return redirect()->route('foods.index')->with('success', 'Thêm sản phẩm thành công!');
    }

    public function show(string $id)
    {
        $food = \App\Models\Food::findOrFail($id);
        return view('foods.show', compact('food'));
    }

    public function edit(string $id)
    {
        //
    }

    public function update(Request $request, string $id)
    {
        //
    }

    public function destroy(string $id)
    {
        //
    }
}
