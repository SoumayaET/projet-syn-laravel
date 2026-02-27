<?php

namespace App\Http\Controllers;

use App\Models\Owners;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OwnersController extends Controller
{
    // عرض جميع المالكين
    public function index()
    {
        return Owners::select('id', 'name', 'email', 'phone', 'role')->get();
    }

    // إضافة مالك جديد
    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:owners,email',
            'phone'    => 'nullable|string|max:50',
            'password' => 'required|string|min:6',
            'role'     => 'required|in:hotel_owner,cafe_owner,both'
        ]);

        $owner = Owners::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'role'     => $request->role
        ]);

        return response()->json([
            'message' => 'Owner created successfully',
            'owner'   => $owner
        ]);
    }

    // عرض مالك محدد
    public function show(Owners $owner)
    {
        return response()->json([
            'owner' => $owner
        ]);
    }

    // تحديث مالك
    public function update(Request $request, Owners $owner)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:owners,email,' . $owner->id,
            'phone'    => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
            'role'     => 'required|in:hotel_owner,cafe_owner,both'
        ]);

        $owner->name  = $request->name;
        $owner->email = $request->email;
        $owner->phone = $request->phone;

        if ($request->filled('password')) {
            $owner->password = Hash::make($request->password);
        }

        $owner->role = $request->role;
        $owner->save();

        return response()->json([
            'message' => 'Owner updated successfully',
            'owner'   => $owner
        ]);
    }

    // حذف مالك
    public function destroy(Owners $owner)
    {
        $owner->delete();

        return response()->json([
            'message' => 'Owner deleted successfully'
        ]);
    }
}