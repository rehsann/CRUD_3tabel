<?php

namespace App\Http\Controllers;

use App\Models\Trip;
use Illuminate\Http\Request;
use App\Models\Destination;

class TripController extends Controller
{
   public function create()
{
    $destinations = Destination::all();
    return view('trips.create', compact('destinations'));
}

public function store(Request $request)
{
    $data = $request->validate([
        'destination_id' => 'required|exists:destinations,id',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'notes' => 'nullable|string',
    ]);

    Trip::create($data);

    return redirect()->route('trips.index')->with('success', 'Trip berhasil ditambahkan!');
}

public function edit(Trip $trip)
{
    $destinations = Destination::all();
    return view('trips.edit', compact('trip', 'destinations'));
}

public function update(Request $request, Trip $trip)
{
    $data = $request->validate([
        'destination_id' => 'required|exists:destinations,id',
        'start_date' => 'required|date',
        'end_date' => 'required|date|after_or_equal:start_date',
        'notes' => 'nullable|string',
    ]);

    $trip->update($data);

    return redirect()->route('trips.index')->with('success', 'Trip berhasil diupdate!');
}
    public function index()
    {
        $trips = Trip::all(); // Pastikan model Trip sudah di-use di atas
        return view('trips.index', compact('trips'));
    }
}