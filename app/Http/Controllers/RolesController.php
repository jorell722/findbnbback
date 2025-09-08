<?php

namespace App\Http\Controllers;

use App\Models\Roles;
use Illuminate\Http\Request;

class RolesController extends Controller
{
    // Create Role
    public function saveRole(Request $request)
    {       
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string|max:1000'
        ]);

        try {
            $role = new Roles();
            $role->name = $request->name;
            $role->description = $request->description;
            $role->save();

            return response()->json($role);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to create a role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Fetch all Roles
    public function fetchRoles()
    {
        try {
            $roles = Roles::all();
            return response()->json($roles);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch roles.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Fetch specific Role
    public function fetchRole($id)
    {
        try {
            $role = Roles::findOrFail($id);
            return response()->json($role);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to fetch role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Update Role
    public function updateRole($id, Request $request)
    {
        try {
            $role = Roles::findOrFail($id);
            $this->authorize('update', $role);

            $request->validate([
                'name' => 'required|string',
                'description' => 'nullable|string|max:1000'
            ]);

            $role->name = $request->name;
            $role->description = $request->description;
            $role->save();

            return response()->json($role);

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to update role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }

    // Delete Role
    public function deleteRole($id)
    {
        $this->authorize('delete', Role::class);

        try {
            $role = Roles::findOrFail($id);
            $role->delete();

            return response()->json("Role Deleted Successfully");

        } catch (\Exception $error) {
            return response()->json([
                "Error" => "Failed to delete role.",
                "Message" => $error->getMessage()
            ], 500);
        }
    }
}