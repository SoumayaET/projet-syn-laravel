<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Trip;
use Illuminate\Http\Request;

class TripsController extends Controller
{
    // LIST
    public function index()
    {
        $trips = Trip::select(
            'id',
            'name',
            'departure',
            'duration',
            'price',
            'image',
            'user_id'
        )->get();

        $trips->map(function ($trip) {
            $trip->image_url = $trip->image
                ? asset('storage/trips/image/' . $trip->image)
                : null;
            return $trip;
        });

        return response()->json($trips);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'departure'   => 'required',
            'duration'    => 'required',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'activities'  => 'nullable|string',
            'services'    => 'nullable|string',
            'map_url'     => 'nullable|url',
            'image'       => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('trips/image', $request->image, $imageName);
            $data['image'] = $imageName;
        }

        $trip = Trip::create($data);

        return response()->json([
            'message' => 'Trip added successfully',
            'trip'    => $trip
        ]);
    }

    // SHOW (DETAILS 🔥)
    public function show(Trip $trip)
    {
        $trip->image_url = $trip->image
            ? asset('storage/trips/image/' . $trip->image)
            : null;

        return response()->json($trip);
    }

    // UPDATE
    public function update(Request $request, Trip $trip)
    {
        $request->validate([
            'name'        => 'required',
            'departure'   => 'required',
            'duration'    => 'required',
            'price'       => 'required|numeric',
            'description' => 'nullable|string',
            'activities'  => 'nullable|string',
            'services'    => 'nullable|string',
            'map_url'     => 'nullable|url',
            'image'       => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($trip->image && Storage::disk('public')->exists("trips/image/".$trip->image)) {
                Storage::disk('public')->delete("trips/image/".$trip->image);
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('trips/image', $request->image, $imageName);

            $data['image'] = $imageName;
        }

        $trip->update($data);

        return response()->json([
            'message' => 'Trip updated successfully',
            'trip'    => $trip
        ]);
    }

    // DELETE
    public function destroy(Trip $trip)
    {
        if ($trip->image && Storage::disk('public')->exists("trips/image/".$trip->image)) {
            Storage::disk('public')->delete("trips/image/".$trip->image);
        }

        $trip->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}