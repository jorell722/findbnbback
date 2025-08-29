<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Hosts;
class HostsController extends Controller
{
    public function index()
    {
        return response()->json(Hosts::all());
    }

    public function show($id)
    {
        $host = Hosts::find($id);
        if ($host) {
            return response()->json($host);
        } else {
            return response()->json(['message' => 'Host not found'], 404);
        }
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        try {
            $host = Hosts::create($validated);
            return response()->json($host, 201);
        } catch (\Exception $exception) {
            return response()->json(['error' => 'Failed to create host', 'message' => $exception->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'user_id' => 'sometimes|required|exists:users,id',
        ]);

        try {
            $host = Hosts::findOrFail($id);
            $host->update($validated);
            return response()->json($host);
        } catch (\Exception $exception) {
            return response()->json(['error' => 'Failed to update host', 'message' => $exception->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            $host = Hosts::findOrFail($id);
            $host->delete();
            return response()->json(['message' => 'Host deleted successfully']);
        } catch (\Exception $exception) {
            return response()->json(['error' => 'Failed to delete host', 'message' => $exception->getMessage()], 500);
        }
    }
}
