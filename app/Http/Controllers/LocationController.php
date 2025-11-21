<?php

namespace App\Http\Controllers;

use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locations = Location::orderBy('name')->get();
        return view('locations.index', compact('locations'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('locations.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        // Default to active if not specified
        if (!isset($validated['is_active'])) {
            $validated['is_active'] = true;
        }

        Location::create($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil dibuat.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Location $location)
    {
        $items = $location->items()->orderBy('name')->get();
        return view('locations.show', compact('location', 'items'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Location $location)
    {
        return view('locations.edit', compact('location'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Location $location)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:locations,name,' . $location->id,
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        // Handle checkbox for is_active
        $validated['is_active'] = $request->has('is_active');

        $location->update($validated);

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Location $location)
    {
        // Check if there are any items associated with this location
        if ($location->items()->count() > 0) {
            return redirect()->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki barang yang terkait.');
        }

        // Check if there are any stock levels associated with this location
        if ($location->stockLevels()->count() > 0) {
            return redirect()->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki stok yang terkait.');
        }

        // Check if there are any transactions associated with this location
        if ($location->transactions()->count() > 0) {
            return redirect()->route('locations.index')
                ->with('error', 'Lokasi tidak dapat dihapus karena masih memiliki transaksi yang terkait.');
        }

        $location->delete();

        return redirect()->route('locations.index')
            ->with('success', 'Lokasi berhasil dihapus.');
    }
}
