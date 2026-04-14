<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Hotel;
use Illuminate\Http\Request;

class HotelsController extends Controller
{
    // عرض الفنادق
    public function index()
    {
        $hotels = Hotel::all();

        $hotels->map(function ($hotel) {
            $hotel->image_url = $hotel->image
                ? asset('storage/hotels/image/' . $hotel->image)
                : null;
            return $hotel;
        });

        return response()->json($hotels);
    }

    // إضافة فندق
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required',
            'address'  => 'required',
            'stars'    => 'required|integer|min:1|max:5',
            'phone'    => 'required',
            'image'    => 'nullable|image'
        ]);

        $data = $request->all();

        // رفع الصورة
        if ($request->hasFile('image')) {
            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('hotels/image', $request->image, $imageName);
            $data['image'] = $imageName;
        }

        $hotel = Hotel::create($data);

        $hotel->image_url = $hotel->image
            ? asset('storage/hotels/image/' . $hotel->image)
            : null;

        return response()->json([
            'message' => 'Hotel added successfully',
            'hotel'   => $hotel
        ]);
    }

    // عرض فندق واحد
    public function show(Hotel $hotel)
    {
        $hotel->image_url = $hotel->image
            ? asset('storage/hotels/image/' . $hotel->image)
            : null;

        return response()->json($hotel);
    }

    // تحديث
    public function update(Request $request, Hotel $hotel)
    {
        $request->validate([
            'name'     => 'required',
            'address'  => 'required',
            'stars'    => 'required|integer|min:1|max:5',
            'phone'    => 'required',
            'image'    => 'nullable|image'
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {

            if ($hotel->image && Storage::disk('public')->exists("hotels/image/".$hotel->image)) {
                Storage::disk('public')->delete("hotels/image/".$hotel->image);
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('hotels/image', $request->image, $imageName);

            $data['image'] = $imageName;
        }

        $hotel->update($data);

        $hotel->image_url = $hotel->image
            ? asset('storage/hotels/image/' . $hotel->image)
            : null;

        return response()->json([
            'message' => 'Hotel updated successfully',
            'hotel'   => $hotel
        ]);
    }

    // حذف
    public function destroy(Hotel $hotel)
    {
        if ($hotel->image && Storage::disk('public')->exists("hotels/image/".$hotel->image)) {
            Storage::disk('public')->delete("hotels/image/".$hotel->image);
        }

        $hotel->delete();

        return response()->json([
            'message' => 'Deleted successfully'
        ]);
    }
}