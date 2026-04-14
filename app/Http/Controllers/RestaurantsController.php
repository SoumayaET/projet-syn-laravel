<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class RestaurantsController extends Controller
{
    // LIST
    public function index()
    {
        $restaurants = Restaurant::select(
            'id',
            'name',
            'address',
            'cuisine',
            'phone',
            'image',
            'user_id'
        )->get();

        $restaurants->map(function ($r) {
            $r->image_url = $r->image
                ? asset('storage/restaurants/image/' . $r->image)
                : null;
            return $r;
        });

        return response()->json($restaurants);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'cuisine'            => 'required',
            'phone'              => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'specialties'        => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('restaurants/image', $request->image, $imageName);
            $data['image'] = $imageName;
        }

        $restaurant = Restaurant::create($data);

        return response()->json([
            'message' => 'Restaurant added successfully',
            'restaurant' => $restaurant
        ]);
    }

    // SHOW (DETAILS 🔥)
    public function show(Restaurant $restaurant)
    {
        $restaurant->image_url = $restaurant->image
            ? asset('storage/restaurants/image/' . $restaurant->image)
            : null;

        return response()->json($restaurant);
    }

    // UPDATE
    public function update(Request $request, Restaurant $restaurant)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'cuisine'            => 'required',
            'phone'              => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'specialties'        => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($restaurant->image && Storage::disk('public')->exists("restaurants/image/".$restaurant->image)) {
                Storage::disk('public')->delete("restaurants/image/".$restaurant->image);
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('restaurants/image', $request->image, $imageName);

            $data['image'] = $imageName;
        }

        $restaurant->update($data);

        return response()->json([
            'message' => 'Restaurant updated successfully',
            'restaurant' => $restaurant
        ]);
    }

    // DELETE
    public function destroy(Restaurant $restaurant)
    {
        if ($restaurant->image && Storage::disk('public')->exists("restaurants/image/".$restaurant->image)) {
            Storage::disk('public')->delete("restaurants/image/".$restaurant->image);
        }

        $restaurant->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}