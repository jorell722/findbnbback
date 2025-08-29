<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SuppliesController extends Controller
{
   public function index()
   {
       $supplies = Supply::all();
       return response()->json($supplies);
   }
   public function show($id)
   {
       $supply = Supply::find($id);
       if ($supply) {
           return response()->json($supply);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
   public function store(Request $request)
   {
       $supply = Supply::create($request->all());
       return response()->json($supply, 201);
   }
   public function update(Request $request, $id)
   {
       $supply = Supply::find($id);
       if ($supply) {
           $supply->update($request->all());
           return response()->json($supply);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
   public function destroy($id)
   {
       $supply = Supply::find($id);
       if ($supply) {
           $supply->delete();
           return response()->json(['message' => 'Supply deleted']);
       }
       return response()->json(['message' => 'Supply not found'], 404);
   }
}
