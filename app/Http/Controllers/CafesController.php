<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Cafe;
use Illuminate\Http\Request;

class CafesController extends Controller
{
    // LIST (cards)
    public function index()
    {
        $cafes = Cafe::select(
            'id',
            'name',
            'address',
            'type',
            'phone',
            'image',
            'user_id'
            
        )->get();

        $cafes->map(function ($cafe) {
            $cafe->image_url = $cafe->image
                ? asset('storage/cafes/image/' . $cafe->image)
                : null;
            return $cafe;
        });

        return response()->json($cafes);
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'type'               => 'required',
            'phone'              => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('cafes/image', $request->image, $imageName);
            $data['image'] = $imageName;
        }

        $cafe = Cafe::create($data);

        return response()->json([
            'message' => 'Cafe added successfully',
            'cafe'    => $cafe
        ]);
    }

    // SHOW (details 🔥)
    public function show(Cafe $cafe)
    {
        $cafe->image_url = $cafe->image
            ? asset('storage/cafes/image/' . $cafe->image)
            : null;

        return response()->json($cafe);
    }

    // UPDATE
    public function update(Request $request, Cafe $cafe)
    {
        $request->validate([
            'name'               => 'required',
            'address'            => 'required',
            'type'               => 'required',
            'phone'              => 'required',
            'description'        => 'nullable|string',
            'ambiance'           => 'nullable|string',
            'services'           => 'nullable|string',
            'nearby_activities'  => 'nullable|string',
            'map_url'            => 'nullable|url',
            'image'              => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($cafe->image && Storage::disk('public')->exists("cafes/image/".$cafe->image)) {
                Storage::disk('public')->delete("cafes/image/".$cafe->image);
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('cafes/image', $request->image, $imageName);

            $data['image'] = $imageName;
        }

        $cafe->update($data);

        return response()->json([
            'message' => 'Cafe updated successfully',
            'cafe'    => $cafe
        ]);
    }

    // DELETE
    public function destroy(Cafe $cafe)
    {
        if ($cafe->image && Storage::disk('public')->exists("cafes/image/".$cafe->image)) {
            Storage::disk('public')->delete("cafes/image/".$cafe->image);
        }

        $cafe->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}