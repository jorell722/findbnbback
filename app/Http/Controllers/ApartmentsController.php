<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Apartments;

class ApartmentsController extends Controller
{
   public function index()
   {
       $apartments = Apartments::all();
       return response()->json($apartments);
   }

   public function show($id)
   {
       $apartment = Apartments::find($id);
       if ($apartment) {
           return response()->json($apartment);
       } else {
           return response()->json(['message' => 'Apartment not found'], 404);
       }
   }
   public function store(Request $request)
   {
       $validated = $request->validate([
           'realtor_id' => 'required|integer',
    'host_id' => 'required|integer',
    'image_url' => 'required|string|max:255',
    'location' => 'required|string|max:255',
    'price' => 'required|integer',
    'num_bedrooms' => 'required|integer',
    'num_square_feet' => 'required|integer',
    'description' => 'nullable|string|max:1000'
       ]);

       try {
           $apartment = Apartments::create($validated);
           return response()->json($apartment, 201);
       } catch (\Exception $exception) {
           return response()->json(['error' => 'Failed to create apartment', 'message' => $exception->getMessage()], 500);
       }
   }    
   public function update(Request $request, $id)
   {
       $validated = $request->validate([
           'location' => 'sometimes|required|string|max:255',
           'price' => 'sometimes|required|integer',
           'num_bedrooms' => 'sometimes|required|integer',
           'num_square_feet' => 'sometimes|required|integer',
           'description' => 'nullable|string|max:1000'
       ]);

       try {
           $apartment = Apartments::findOrFail($id);
           $apartment->update($validated);
           return response()->json($apartment);
       } catch (\Exception $exception) {
           return response()->json(['error' => 'Failed to update apartment', 'message' => $exception->getMessage()], 500);
       }
   }
   public function destroy($id)
   {
       try {
           $apartment = Apartments::findOrFail($id);
           $apartment->delete();
           return response()->json(['message' => 'Apartment deleted successfully']);
       } catch (\Exception $exception) {
           return response()->json(['error' => 'Failed to delete apartment', 'message' => $exception->getMessage()], 500);
       }
   }
}
