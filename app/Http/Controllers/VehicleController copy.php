<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    /**
     * Display a listing of all vehicles.
     */
    public function index()
    {
        $vehicles = Vehicle::paginate(5);
        return view('screens.Vehicles', compact('vehicles'));
    }

    /**
     * Store a newly created vehicle in database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'license_plate' => 'required|string|unique:vehicles',
            'vehicle_type' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'year' => 'nullable|integer',
            'color' => 'nullable|string',
            'mileage' => 'nullable|integer',
            'registration_number' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
            'seats' => 'nullable|integer',
            'description' => 'nullable|string',
            'vin' => 'nullable|string',
        ]);

        Vehicle::create($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Vehicle added successfully!'], 201);
        }

        return redirect()->route('vehicles')->with('success', 'Vehicle added successfully!');
    }

    /**
     * Display the specified vehicle.
     */
    public function show(Vehicle $vehicle)
    {
        return response()->json($vehicle);
    }

    /**
     * Update the specified vehicle in database.
     */
    public function update(Request $request, Vehicle $vehicle)
    {
        $validated = $request->validate([
            'make' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'license_plate' => 'required|string|unique:vehicles,license_plate,' . $vehicle->id,
            'vehicle_type' => 'required|string',
            'price_per_day' => 'required|numeric|min:0',
            'status' => 'required|in:available,rented,maintenance',
            'year' => 'nullable|integer',
            'color' => 'nullable|string',
            'mileage' => 'nullable|integer',
            'registration_number' => 'nullable|string',
            'fuel_type' => 'nullable|string',
            'transmission' => 'nullable|string',
            'seats' => 'nullable|integer',
            'description' => 'nullable|string',
            'vin' => 'nullable|string',
        ]);

        $vehicle->update($validated);

        if ($request->ajax()) {
            return response()->json(['success' => 'Vehicle updated successfully!'], 200);
        }

        return redirect()->route('vehicles')->with('success', 'Vehicle updated successfully!');
    }

    /**
     * Remove the specified vehicle from database.
     */
    public functisponse()->json(['success' => 'Vehicle deleted successfully!'], 200
    {
        $vehicle->delete();

        return redirect()->route('vehicles')->with('success', 'Vehicle deleted successfully!');
    }
}
