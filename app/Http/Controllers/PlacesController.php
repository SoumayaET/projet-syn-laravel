<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Place;
use Illuminate\Http\Request;

class PlacesController extends Controller
{
    // LIST
    public function index()
    {
        $places = Place::select(
            'id',
            'name',
            'address',
            'category',
            'image',
            'user_id'
        )->get();

        $places->map(function ($place) {
            $place->image_url = $place->image
                ? asset('storage/places/image/' . $place->image)
                : null;
            return $place;
        });

        return response()->json($places);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'category'           => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'opening_hours'      => 'nullable|string',
            'entry_fee'          => 'nullable|string',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('places/image', $request->image, $imageName);
            $data['image'] = $imageName;
        }

        $place = Place::create($data);

        return response()->json([
            'message' => 'Place added successfully',
            'place'   => $place
        ]);
    }

    // SHOW (DETAILS 🔥)
    public function show(Place $place)
    {
        $place->image_url = $place->image
            ? asset('storage/places/image/' . $place->image)
            : null;

        return response()->json($place);
    }

    // UPDATE
    public function update(Request $request, Place $place)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'category'           => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'opening_hours'      => 'nullable|string',
            'entry_fee'          => 'nullable|string',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($place->image && Storage::disk('public')->exists("places/image/".$place->image)) {
                Storage::disk('public')->delete("places/image/".$place->image);
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('places/image', $request->image, $imageName);

            $data['image'] = $imageName;
        }

        $place->update($data);

        return response()->json([
            'message' => 'Place updated successfully',
            'place'   => $place
        ]);
    }

    // DELETE
    public function destroy(Place $place)
    {
        if ($place->image && Storage::disk('public')->exists("places/image/".$place->image)) {
            Storage::disk('public')->delete("places/image/".$place->image);
        }

        $place->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}