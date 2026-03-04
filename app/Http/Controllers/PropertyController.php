<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    // Show all properties
    public function index()
    {
        $properties = Property::with('units')->get();
        $totalUnits = $properties->sum('total_units');
        $unitsCount = \App\Models\Unit::count();
        $tenantsCount = \App\Models\Tenant::count();
        $paymentsTotal = \App\Models\Payment::sum('amount');

        return view('properties.index', compact('properties', 'totalUnits', 'unitsCount', 'tenantsCount', 'paymentsTotal'));
    }

    // Show create form
    public function create()
    {
        return view('properties.create');
    }

    // Save new property
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'total_units' => 'required|integer',
        ]);

        Property::create($request->all());

        return redirect()->route('properties.index')->with('success', 'Property created successfully.');
    }

    // Show edit form
    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    // Update property
    public function update(Request $request, Property $property)
    {
        $request->validate([
            'name' => 'required',
            'location' => 'required',
            'total_units' => 'required|integer',
        ]);

        $property->update($request->all());

        return redirect()->route('properties.index')->with('success', 'Property updated successfully.');
    }

    // Delete property
    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()->route('properties.index')->with('success', 'Property deleted successfully.');
    }
}
