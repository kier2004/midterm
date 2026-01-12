<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Vehicle;

class BrandController extends Controller
{
    public function index()
    {

        $brands = Brand::latest()->get();
        return view('brand', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        Brand::create($validated);
        return redirect()->back()->with('success', 'Brand added successfully.');
    }

    public function update(Request $request, Brand $brand)
    {
        $validated = $request->validate([
            'brand' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ]);

        $brand->update($validated);
        return redirect()->back()->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();
        return redirect()->back()->with('success', 'Brand deleted successfully.');
    }
}
