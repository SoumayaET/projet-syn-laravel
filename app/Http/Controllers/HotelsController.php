<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Hotels;
use Illuminate\Http\Request;

class HotelsController extends Controller
{
    // عرض قائمة الفنادق
    public function index()
    {
        $hotels = Hotels::select('id', 'name', 'address', 'stars', 'phone', 'image')->get();

        // إضافة رابط الصورة الكامل لكل فندق
        $hotels->map(function ($hotel) {
            $hotel->image_url = $hotel->image 
                ? asset('storage/hotels/image/' . $hotel->image) 
                : null;
            return $hotel;
        });

        return response()->json($hotels);
    }

    // إضافة فندق جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'           => 'required',
            'address'        => 'required',
            'stars'          => 'required|integer',
            'phone'          => 'required',
            // 'destination_id' => 'required|integer',
            // 'owner_id'       => 'required|integer',
            'image'          => 'required|image'
        ]);

        $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('hotels/image', $request->image, $imageName);

        $hotel = Hotels::create($request->post() + ['image' => $imageName]);

        return response()->json([
            'message'   => 'Hotel added successfully',
            'hotel'     => $hotel,
            'image_url' => asset('storage/hotels/image/' . $imageName)
        ]);
    }

    // عرض فندق محدد
    public function show(Hotels $hotels)
    {
        $hotels->image_url = $hotels->image 
            ? asset('storage/hotels/image/' . $hotels->image) 
            : null;

        return response()->json([
            'hotel' => $hotels
        ]);
    }

    // تحديث فندق
    public function update(Request $request, Hotels $hotels)
    {
        $request->validate([
            'name'           => 'required',
            'address'        => 'required',
            'stars'          => 'required|integer',
            'phone'          => 'required',
            // 'destination_id' => 'required|integer',
            // 'owner_id'       => 'nullable|integer',
            'image'          => 'nullable|image'
        ]);

        $hotels->fill($request->post())->update();

        if ($request->hasFile('image')) {
            if ($hotels->image && Storage::disk('public')->exists("hotels/image/{$hotels->image}")) {
                Storage::disk('public')->delete("hotels/image/{$hotels->image}");
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('hotels/image', $request->image, $imageName);

            $hotels->image = $imageName;
            $hotels->save();
        }

        $hotels->image_url = $hotels->image 
            ? asset('storage/hotels/image/' . $hotels->image) 
            : null;

        return response()->json([
            'message' => 'Hotel updated successfully',
            'hotel'   => $hotels
        ]);
    }

    // حذف فندق
    public function destroy(Hotels $hotels)
    {
        if ($hotels->image && Storage::disk('public')->exists("hotels/image/{$hotels->image}")) {
            Storage::disk('public')->delete("hotels/image/{$hotels->image}");
        }

        $hotels->delete();

        return response()->json([
            'message' => 'Hotel deleted successfully'
        ]);
    }
}