<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
class SupplierController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::all();
        return response()->json($suppliers);
    }
    public function show($id)
    {
        $supplier = Supplier::find($id);
        if ($supplier) {
            return response()->json($supplier);
        }
        return response()->json(['message' => 'Supplier not found'], 404);
    }
    public function store(Request $request)
    {
        $supplier = Supplier::create($request->all());
        return response()->json($supplier, 201);
    }
    public function update(Request $request, $id)
    {
        $supplier = Supplier::find($id);
        if ($supplier) {
            $supplier->update($request->all());
            return response()->json($supplier);
        }
        return response()->json(['message' => 'Supplier not found'], 404);
    }
    public function destroy($id)
    {
        $supplier = Supplier::find($id);
        if ($supplier) {
            $supplier->delete();
            return response()->json(['message' => 'Supplier deleted']);
        }
        return response()->json(['message' => 'Supplier not found'], 404);
    }
}
