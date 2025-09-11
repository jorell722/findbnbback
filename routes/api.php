<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\RolesController;
use App\Http\Controllers\ApartmentsController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\SuppliesController;
use App\Http\Controllers\CleanerController;
use App\Http\Controllers\HouseManagersController;
use App\Http\Controllers\MarketerController;
use App\Http\Controllers\ApartmentDetailsController;
use App\Http\Controllers\HostsController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RealtorController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::get('/getAllRoles',[RolesController::class, 'fetchRoles']);

//Routes that are protected

Route::middleware('auth:sanctum')->group(function (){
Route::post ('/logout', [AuthController::class, 'logout']);
Route::post('/createRole', [RolesController::class, 'saveRole']);
Route::get('/getRole/{id}', [RolesController::class, 'fetchRole']);
Route::put('/updateRole/{id}', [RolesController::class, 'updateRole']);
Route::delete('/deleteRole/{id}', [RolesController::class, 'deleteRole']);
});

Route::post('/apartment', [ApartmentsController::class, 'store']);
Route::get('/apartments/{id}', [ApartmentsController::class, 'show']);
Route::patch('/apartments/{id}', [ApartmentsController::class, 'update']);
Route::delete('/apartments/{id}', [ApartmentsController::class, 'destroy']);
Route::get('/apartments', [ApartmentsController::class, 'index']);

Route::post('supplier', [SupplierController::class, 'store']);
Route::get('suppliers/{id}', [SupplierController::class, 'show']);
Route::put('suppliers/{id}', [SupplierController::class, 'update']);
Route::delete('suppliers/{id}', [SupplierController::class, 'destroy']);
Route::get('suppliers', [SupplierController::class, 'index']);

Route::get('supplies', [SuppliesController::class, 'index']);
Route::get('supplies/{id}', [SuppliesController::class, 'show']);
Route::put('supplies/{id}', [SuppliesController::class, 'update']);
Route::delete('supplies/{id}', [SuppliesController::class, 'destroy']);
Route::post('supply', [SuppliesController::class, 'store']);

Route::post('cleaner', [CleanerController::class, 'store']);
Route::get('cleaners/{id}', [CleanerController::class, 'show']);
Route::delete('cleaners/{id}', [CleanerController::class, 'destroy']);
Route::put('cleaners/{id}', [CleanerController::class, 'update']);
Route::get('cleaners', [CleanerController::class, 'index']);

Route::post('houseManager', [HouseManagersController::class, 'store']);
Route::get('houseManagers/{id}', [HouseManagersController::class, 'show']);
Route::put('houseManagers/{id}', [HouseManagersController::class, 'update']);
Route::delete('houseManagers/{id}', [HouseManagersController::class, 'destroy']);
Route::get('houseManagers', [HouseManagersController::class, 'index']);

Route::post('marketer', [MarketerController::class, 'store']);
Route::get('marketers/{id}', [MarketerController::class, 'show']);
Route::put('marketers/{id}', [MarketerController::class, 'update']);
Route::delete('marketers/{id}', [MarketerController::class, 'destroy']);
Route::get('marketers', [MarketerController::class, 'index']);

Route::get('apartmentDetails', [ApartmentDetailsController::class, 'show']);
Route::post('apartmentDetail', [ApartmentDetailsController::class, 'store']);  
Route::put('apartmentDetails/{id}', [ApartmentDetailsController::class, 'update']);
Route::delete('apartmentDetails/{id}', [ApartmentDetailsController::class, 'destroy']);

Route::get('hosts', [HostsController::class, 'index']);
Route::get('hosts/{id}', [HostsController::class, 'show']);
Route::post('host', [HostsController::class, 'store']);
Route::put('hosts/{id}', [HostsController::class, 'update']);
Route::delete('hosts/{id}', [HostsController::class, 'destroy']);

Route::get('realtors', [RealtorController::class, 'index']);
Route::get('realtors/{id}', [RealtorController::class, 'show']);
Route::post('realtor', [RealtorController::class, 'store']);
Route::put('realtors/{id}', [RealtorController::class, 'update']);
Route::delete('realtors/{id}', [RealtorController::class, 'destroy']);

Route::get('/ping', function () {
    return response()->json(['status' => 'ok']);
});
