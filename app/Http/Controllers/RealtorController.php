<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Realtor;

class RealtorController extends Controller
{
    public function index()
    {
        $realtors = Realtor::all();
        return response()->json($realtors);
    }
    public function store(Request $request)
    {
        $realtor = Realtor::create($request->all());
        return response()->json($realtor, 201);
    }
    public function update(Request $request, $id)
    {
        $realtor = Realtor::findOrFail($id);
        $realtor->update($request->all());
        return response()->json($realtor);
    }
    public function destroy($id)
    {
        $realtor = Realtor::findOrFail($id);
        $realtor->delete();
        return response()->json(null, 204);
    }
    public function show($id)
    {
        $realtor = Realtor::find($id);
        if ($realtor) {
            return response()->json($realtor);
        }
        return response()->json(['message' => 'Realtor not found'], 404);
    }
}
