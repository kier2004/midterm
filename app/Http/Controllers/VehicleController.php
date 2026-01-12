<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Brand;

class VehicleController extends Controller
{
    public function index()
    {

        $vehicles = Vehicle::with('brand')->latest()->get();
        $brands = Brand::all();
        $activeBrands = Brand::count();

        return view('dashboard', compact('vehicles', 'brands', 'activeBrands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'brand_id' => 'required|exists:brands,id',
        ]);

        Vehicle::create($validated);
        
        return redirect()->back()->with('success', 'Vehicle added successfully.');
    }

    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
            'brand_id' => 'required|exists:brands,id',
        ]);

        $vehicle->update($validated);
        return redirect()->back()->with('success', 'Vehicle updated successfully.');
    }

    public function destroy(Vehicle $vehicle)
    {
        $vehicle->delete();
        return redirect()->back()->with('success', 'Vehicle deleted successfully.');
    }
}
