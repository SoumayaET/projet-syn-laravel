<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Models\Cafe;
use Illuminate\Http\Request;

class CafeController extends Controller
{
    // عرض جميع المقاهي
    public function index()
    {
        $cafes = Cafe::select('id','name','address','phone','image','average_price')->get();

        $cafes->map(function ($cafe) {
            $cafe->image_url = $cafe->image
                ? asset('storage/cafes/image/' . $cafe->image)
                : null;
            return $cafe;
        });

        return response()->json($cafes);
    }

    // إضافة مقهى جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'          => 'required',
            'address'       => 'required',
            'phone'         => 'nullable',
            'average_price' => 'nullable|numeric',
            'image'         => 'required|image'
        ]);

        $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
        Storage::disk('public')->putFileAs('cafes/image', $request->image, $imageName);

        $cafe = Cafe::create($request->post() + ['image' => $imageName]);

        return response()->json([
            'message' => 'Cafe added successfully',
            'cafe'    => $cafe,
            'image_url' => asset('storage/cafes/image/' . $imageName)
        ]);
    }

    // عرض مقهى واحد
    public function show(Cafe $cafe)
    {
        $cafe->image_url = $cafe->image
            ? asset('storage/cafes/image/' . $cafe->image)
            : null;

        return response()->json([
            'cafe' => $cafe
        ]);
    }

    // تحديث مقهى
    public function update(Request $request, Cafe $cafe)
    {
        $request->validate([
            'name'          => 'required',
            'address'       => 'required',
            'phone'         => 'nullable',
            'average_price' => 'nullable|numeric',
            'image'         => 'nullable|image'
        ]);

        $cafe->fill($request->post())->update();

        if ($request->hasFile('image')) {

            if ($cafe->image && Storage::disk('public')->exists("cafes/image/{$cafe->image}")) {
                Storage::disk('public')->delete("cafes/image/{$cafe->image}");
            }

            $imageName = Str::random(10) . '.' . $request->image->getClientOriginalExtension();
            Storage::disk('public')->putFileAs('cafes/image', $request->image, $imageName);

            $cafe->image = $imageName;
            $cafe->save();
        }

        $cafe->image_url = $cafe->image
            ? asset('storage/cafes/image/' . $cafe->image)
            : null;

        return response()->json([
            'message' => 'Cafe updated successfully',
            'cafe' => $cafe
        ]);
    }

    // حذف مقهى
    public function destroy(Cafe $cafe)
    {
        if ($cafe->image && Storage::disk('public')->exists("cafes/image/{$cafe->image}")) {
            Storage::disk('public')->delete("cafes/image/{$cafe->image}");
        }

        $cafe->delete();

        return response()->json([
            'message' => 'Cafe deleted successfully'
        ]);
    }
}