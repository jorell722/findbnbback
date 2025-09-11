<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Apartment;

class ApartmentsController extends Controller
{
   public function index()
   {
       $apartments = Apartment::all();
       return response()->json($apartments);
   }

   public function show($id)
   {
       $apartment = Apartment::find($id);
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
        'description' => 'nullable|string|max:1000',
    ]);
    Log::info('Apartment store called', ['request' => $request->all()]);

    // 👇 test if validation works
    return response()->json($validated);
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
           $apartment = Apartment::findOrFail($id);
           $apartment->update($validated);
           return response()->json($apartment);
       } catch (\Exception $exception) {
           return response()->json(['error' => 'Failed to update apartment', 'message' => $exception->getMessage()], 500);
       }
   }
   public function destroy($id)
   {
       try {
           $apartment = Apartment::findOrFail($id);
           $apartment->delete();
           return response()->json(['message' => 'Apartment deleted successfully']);
       } catch (\Exception $exception) {
           return response()->json(['error' => 'Failed to delete apartment', 'message' => $exception->getMessage()], 500);
       }
   }
}
