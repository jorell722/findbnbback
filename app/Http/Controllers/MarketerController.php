<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Marketer;

class MarketerController extends Controller
{
    public function index()
    {
        $marketers = Marketer::all();
        return response()->json($marketers);
    }
    public function show($id)
    {
        $marketer = Marketer::find($id);
        if ($marketer) {
            return response()->json($marketer);
        }
        return response()->json(['message' => 'Marketer not found'], 404);
    }
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'bio' => 'nullable|string',
            'years_of_experience' => 'nullable|integer',
            'profile_photo' => 'nullable|image|max:2048', // only images, max 2MB
        ]);

        // Handle photo upload
        if ($request->hasFile('profile_photo')) {
            $data['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        }

        // Get email from logged in user instead of form
        $data['email'] = auth()->user()->email;
        $data['user_id'] = auth()->id();

        $marketer = Marketer::create($data);

        return response()->json($marketer, 201);
    }

    public function update(Request $request, $id)
    {
        $marketer = Marketer::find($id);
        if (!$marketer) {
            return response()->json(['message' => 'Marketer not found'], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|required|string|max:255',
            'phone' => 'sometimes|required|string|max:20',
            'bio' => 'sometimes|nullable|string',
            'years_of_experience' => 'nullable|integer',
            'profile_photo' => 'nullable|image|max:2048',
        ]);

        // If a new photo is uploaded, delete old one
        if ($request->hasFile('profile_photo')) {
            if ($marketer->profile_photo && Storage::disk('public')->exists($marketer->profile_photo)) {
                Storage::disk('public')->delete($marketer->profile_photo);
            }
            $data['profile_photo'] = $request->file('profile_photo')->store('profiles', 'public');
        }
    }

    public function destroy($id)
    {
        $marketer = Marketer::find($id);
        if ($marketer) {
            $marketer->delete();
            return response()->json(['message' => 'Marketer deleted']);
        }
        return response()->json(['message' => 'Marketer not found'], 404);
    }
    
}
