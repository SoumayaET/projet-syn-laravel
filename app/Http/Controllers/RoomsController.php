<?php

namespace App\Http\Controllers;

use App\Models\Rooms;
use Illuminate\Http\Request;

class RoomsController extends Controller
{
    // عرض جميع الغرف
    public function index()
    {
        return Rooms::select('id', 'hotel_id', 'room_type', 'capacity', 'price_per_night', 'availability_status')->get();
    }

    // إضافة غرفة جديدة
    public function store(Request $request)
    {
        $request->validate([
            'hotel_id'           => 'required|integer|exists:hotels,id',
            'room_type'          => 'required|string|max:100',
            'capacity'           => 'required|integer|min:1',
            'price_per_night'    => 'required|numeric|min:0',
            'availability_status'=> 'nullable|string|in:available,booked,maintenance'
        ]);

        $room = Rooms::create($request->post());

        return response()->json([
            'message' => 'Room added successfully',
            'room'    => $room
        ]);
    }

    // عرض غرفة محددة
    public function show(Rooms $room)
    {
        return response()->json([
            'room' => $room
        ]);
    }

    // تحديث غرفة
    public function update(Request $request, Rooms $room)
    {
        $request->validate([
            'hotel_id'           => 'required|integer|exists:hotels,id',
            'room_type'          => 'required|string|max:100',
            'capacity'           => 'required|integer|min:1',
            'price_per_night'    => 'required|numeric|min:0',
            'availability_status'=> 'nullable|string|in:available,booked,maintenance'
        ]);

        $room->fill($request->post())->update();

        return response()->json([
            'message' => 'Room updated successfully',
            'room'    => $room
        ]);
    }

    // حذف غرفة
    public function destroy(Rooms $room)
    {
        $room->delete();

        return response()->json([
            'message' => 'Room deleted successfully'
        ]);
    }
}