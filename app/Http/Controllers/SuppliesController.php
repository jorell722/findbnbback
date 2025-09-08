<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplies; 

class SuppliesController extends Controller
{
   public function index()
   {
       $supplies = Supplies::all();
       return response()->json($supplies);
   }
   public function show($id)
   {
       $supply = Supplies::find($id);
       if ($supply) {
           return response()->json($supply);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
   public function store(Request $request)
   {
       $supply = Supplies::create($request->all());
       return response()->json($supply, 201);
   }
   public function update(Request $request, $id)
   {
       $supply = Supplies::find($id);
       if ($supply) {
           $supply->update($request->all());
           return response()->json($supply);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
   public function destroy($id)
   {
       $supply = Supplies::find($id);
       if ($supply) {
           $supply->delete();
           return response()->json(['message' => 'Supply deleted']);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
}
