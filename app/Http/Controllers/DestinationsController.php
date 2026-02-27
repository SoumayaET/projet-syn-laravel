<?php

namespace App\Http\Controllers;

use App\Models\Destinations;
use Illuminate\Http\Request;

class DestinationsController extends Controller
{
    // عرض جميع الوجهات
    public function index()
    {
        return Destinations::select('id', 'name', 'location', 'description', 'image_url', 'category')->get();
    }

    // إضافة وجهة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|string',
            'category'    => 'required|string|in:beach,mountain,historical,cultural'
        ]);

        $destination = Destinations::create($request->post());

        return response()->json([
            'message'     => 'Destination added successfully',
            'destination' => $destination
        ]);
    }

    // عرض وجهة محددة
    public function show(Destinations $destination)
    {
        return response()->json([
            'destination' => $destination
        ]);
    }

    // تحديث وجهة
    public function update(Request $request, Destinations $destination)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'location'    => 'required|string|max:255',
            'description' => 'nullable|string',
            'image_url'   => 'nullable|string',
            'category'    => 'required|string|in:beach,mountain,historical,cultural'
        ]);

        $destination->fill($request->post())->update();

        return response()->json([
            'message'     => 'Destination updated successfully',
            'destination' => $destination
        ]);
    }

    // حذف وجهة
    public function destroy(Destinations $destination)
    {
        $destination->delete();

        return response()->json([
            'message' => 'Destination deleted successfully'
        ]);
    }
}