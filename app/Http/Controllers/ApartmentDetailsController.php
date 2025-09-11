<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Apartment_Details;

class ApartmentDetailsController extends Controller
{
    
    public function store(Request $request){
        $apartmentDetail = Apartment_Details::create($request->all());
        return response()->json($apartmentDetail, 201);
    }
    public function update(Request $request, $id){
        $apartmentDetail = Apartment_Details::findOrFail($id);
        $apartmentDetail->update($request->all());
        return response()->json($apartmentDetail);
    }
    public function destroy($id){
        $apartmentDetail = Apartment_Details::findOrFail($id);
        $apartmentDetail->delete();
        return response()->json(null, 204);
    }
    public function show($id){
        $apartmentDetail = Apartment_Details::with('apartments')->findOrFail($id);
        return response()->json($apartmentDetail);
    }
    public function index(){
        $apartmentDetails = Apartment_Details::with('apartments')->get();
        return response()->json($apartmentDetails);
    }
}
