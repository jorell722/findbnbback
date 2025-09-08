<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HouseManager;

class HouseManagersController extends Controller
{
    public function index()
    {
        $houseManagers = HouseManager::all();
        return response()->json($houseManagers);
    }
    public function show($id)
    {
        $houseManager = HouseManager::find($id);
        if ($houseManager) {
            return response()->json($houseManager);
        }
        return response()->json(['message' => 'House Manager not found'], 404);
    }
    public function store(Request $request)
    {
        $houseManager = HouseManager::create($request->all());
        return response()->json($houseManager, 201);
    }
    public function update(Request $request, $id)
    {
        $houseManager = HouseManager::find($id);
        if ($houseManager) {
            $houseManager->update($request->all());
            return response()->json($houseManager);
        }
        return response()->json(['message' => 'House Manager not found'], 404);
    }
    public function destroy($id)
    {
        $houseManager = HouseManager::find($id);
        if ($houseManager) {
            $houseManager->delete();
            return response()->json(['message' => 'House Manager deleted']);
        }
        return response()->json(['message' => 'House Manager not found'], 404);
    }
}
