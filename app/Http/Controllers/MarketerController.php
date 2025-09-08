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
        $marketer = Marketer::create($request->all());
        return response()->json($marketer, 201);
    }
    public function update(Request $request, $id)
    {
        $marketer = Marketer::find($id);
        if ($marketer) {
            $marketer->update($request->all());
            return response()->json($marketer);
        }
        return response()->json(['message' => 'Marketer not found'], 404);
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
