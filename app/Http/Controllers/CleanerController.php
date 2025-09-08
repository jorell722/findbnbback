<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cleaner;

class CleanerController extends Controller
{
    public function index()
    {
        $cleaners = Cleaner::all();
        return response()->json($cleaners);
    }
    public function show($id)
    {
        $cleaner = Cleaner::find($id);
        if ($cleaner) {
            return response()->json($cleaner);
        }
        return response()->json(['message' => 'Cleaner not found'], 404);
    }
    public function store(Request $request)
    {
        $cleaner = Cleaner::create($request->all());
        return response()->json($cleaner, 201);
    }
    public function destroy($id)
    {
        $cleaner = Cleaner::find($id);
        if ($cleaner) {
            $cleaner->delete();
            return response()->json(['message' => 'Cleaner deleted successfully']);
        }
        return response()->json(['message' => 'Cleaner not found'], 404);
    }
}