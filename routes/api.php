<?php

use App\Http\Controllers\admin\add\AddAccessoriesController;
use App\Http\Controllers\admin\add\AddCarForRentController;
use App\Http\Controllers\admin\add\AddCarForSalesController;
use App\Http\Controllers\admin\add\AddSparePartsController;
use App\Http\Controllers\admin\delete\DeleteOneObjectController;
use App\Http\Controllers\admin\offers\OffersController;
use App\Http\Controllers\admin\update\UpdateAccessoryController;
use App\Http\Controllers\admin\update\UpdateCarForSaleController;
use App\Http\Controllers\admin\update\UpdatePrice;
use App\Http\Controllers\User\orders\CarOrdersController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Logging;
use App\Http\Controllers\LoginRegisterController;
use App\Http\Controllers\ExternalMaintenanceController;
use App\Http\Controllers\get\GetAllDataController;
use App\Http\Controllers\get\GetColorsController;
use App\Http\Controllers\get\GetOneObjectController;
use App\Http\Controllers\InternalMaintenanceController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\user\payment\StripePayment;
use App\Models\ExternalMaintenance;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();

});
Route::middleware(Logging::class)->group(function () {
    Route::controller(LoginRegisterController::class)->group( function () {
        Route::post('register', 'register');
         Route::post('login', 'login');
         Route::post('loginAdmin', 'loginAdmin');

        });

        Route::post('searchcarforsaleByNameAndModel', [SearchController::class, 'searchcarforsaleByNameAndModel']);
        Route::post('searchcarforrentByNameAndModel', [SearchController::class, 'searchcarforrentByNameAndModel']);
        Route::post('searchaccessoriesByNameAndModel', [SearchController::class, 'searchaccessoriesByNameAndModel']);

        //orders
        Route::post('orderCarForRent', [OrderController::class, 'orderCarForRent']);
        Route::put('addImagesForDriving_Certificate/{id}', [OrderController::class, 'addImagesForDriving_Certificate']);
        Route::put('addImagesForNational_identity/{id}', [OrderController::class, 'addImagesForNational_identity']);
        Route::get('getUserAllOrders', [OrderController::class, 'getUserAllOrders']);



        Route::get('Print_Order_Information', [OrderController::class, 'Print_Order_Information']);
        // get all data api
        Route::get('app/get/getAllCarsForSale', [GetAllDataController::class, 'getAllCarsForSale']);
        Route::get('app/get/getAllAccessories', [GetAllDataController::class, 'getAllAccessories']);
        Route::get('app/get/getAllSapreParts', [GetAllDataController::class, 'getAllSapreParts']);
        Route::get('app/get/getAllCarsForRent', [GetAllDataController::class, 'getAllCarsForRent']);
        Route::get('app/get/getAllColors', [GetAllDataController::class, 'getAllColors']);
        Route::get('app/get/getAllBrands',[GetAllDataController::class, 'getAllBrands']);
        Route::get('app/get/getAllSafetyMeans',[GetAllDataController::class, 'getAllSafetyMeans']);
        Route::get('app/get/getAllComfortSpecifications',[GetAllDataController::class, 'getAllComfortSpecifications']);
        Route::get('app/get/getAllTechnologies',[GetAllDataController::class, 'getAllTechnologies']);
        Route::get('app/get/getAllExteriorEquipments',[GetAllDataController::class, 'getAllExteriorEquipments']);


        // get one object api
        Route::get('app/get/getCarForSaleById', [GetOneObjectController::class, 'getCarForSaleById']);
        Route::get('app/get/getAccessoryById', [GetOneObjectController::class, 'getAccessoryById']);
        Route::get('app/get/getSparePartsById', [GetOneObjectController::class, 'getSparePartsById']);
        Route::get('app/get/getCarForRentById', [GetOneObjectController::class, 'getCarForRentById']);


        // get colors api
        Route::get('app/get/getColorsByCarId', [GetColorsController::class, 'getColorsByCarId']);
        //
        Route::get('app/get/getColorsByAccessoryId', [GetColorsController::class, 'getColorsByAccessoryId']);

        // add car for sale and its info
        Route::post('app/admin/add/addCarForSale', [AddCarForSalesController::class, 'addCarForSale']);
        Route::post('app/admin/add/addCarSaleColorsAndImages', [AddCarForSalesController::class, 'addCarSaleColorsAndImages']);
        Route::post('app/admin/add/addCarSaleSafetyMeans',[AddCarForSalesController::class, 'addCarSaleSafetyMeans']);
        Route::post('app/admin/add/addCarSaleComfort',[AddCarForSalesController::class, 'addCarSaleComfort']);
        Route::post('app/admin/add/addCarSaleTechnology',[AddCarForSalesController::class, 'addCarSaleTechnology']);
        Route::post('app/admin/add/addCarSaleExterior',[AddCarForSalesController::class, 'addCarSaleExterior']);

        Route::post('app/admin/add/addAccessory', [AddAccessoriesController::class, 'addAccessory']);
        Route::post('app/admin/add/addAccessoryColors', [AddAccessoriesController::class, 'addAccessoryColors']);
        Route::post('app/admin/add/AddSpareParts', [AddSparePartsController::class, 'AddSpareParts']);
        Route::post('app/admin/add/addCarForRent', [AddCarForRentController::class, 'addCarForRent']);
        //update car for sale
        Route::put('app/admin/update/updateCarForSale/{id}',[UpdateCarForSaleController::class, 'updateCarForSale']);
        Route::put('app/admin/update/updateCarQuantity/{id}', [UpdateCarForSaleController::class, 'updateCarQuantity']);
        Route::put('app/admin/update/updateCarSaleColor/{id}', [UpdateCarForSaleController::class, 'updateCarSaleColor']);

        Route::put('app/admin/add/addImagesForSpareParts/{id}', [AddSparePartsController::class, 'addImagesForSpareParts']);
        Route::put('app/admin/update/updateColorAccessoryQuantity/{id}', [UpdateAccessoryController::class, 'updateColorAccessoryQuantity']);
        Route::put('app/admin/add/addImagesForRent/{id}', [AddCarForRentController::class, 'addImagesForRent']);
        Route::put('app/admin/add/addImagesForAccessory/{id}', [AddAccessoriesController::class, 'addImagesForAccessory']);
        //UpdatePrice
        Route::put('app/admin/update/UpdateSparePartsPrice/{id}', [UpdatePrice::class, 'UpdateSparePartsPrice']);
        Route::put('app/admin/update/UpdateCarForRentPrice/{id}', [UpdatePrice::class, 'UpdateCarForRentPrice']);
        Route::put('app/admin/update/UpdateCarForSalePrice/{id}', [UpdatePrice::class, 'UpdateCarForSalePrice']);
        Route::put('app/admin/update/UpdateAccessoryPrice/{id}', [UpdatePrice::class, 'UpdateAccessoryPrice']);




        Route::delete('app/admin/delete/deleteCarForSaleById/{id}', [DeleteOneObjectController::class, 'deleteCarForSaleById']);
        Route::delete('app/admin/delete/deleteCarSaleSafety/{car_id}/{safety_id}', [DeleteOneObjectController::class, 'deleteCarSaleSafety']);
        Route::delete('app/admin/delete/deleteCarSaleComfort/{car_id}/{comfort_id}', [DeleteOneObjectController::class, 'deleteCarSaleComfort']);
        Route::delete('app/admin/delete/deleteCarSaleTechnology/{car_id}/{technology_id}', [DeleteOneObjectController::class, 'deleteCarSaleTechnology']);
        Route::delete('app/admin/delete/deleteCarSaleExterior/{car_id}/{exterior_id}', [DeleteOneObjectController::class, 'deleteCarSaleExterior']);
        Route::delete('app/admin/delete/deleteAccessoryById/{id}', [DeleteOneObjectController::class, 'deleteAccessoryById']);
        Route::delete('app/admin/delete/deleteCarForRentById/{id}', [DeleteOneObjectController::class, 'deleteCarForRentById']);
        Route::delete('app/admin/delete/deleteSparePartsById/{id}', [DeleteOneObjectController::class, 'deleteSparePartsById']);


        Route::get('app/admin/offers/saveCarsWithDiscount', [OffersController::class, 'saveCarsWithDiscount']);
        Route::put('app/admin/offers/acceptanceAdmin/{car_id}', [OffersController::class, 'acceptanceAdmin']);
        Route::get('app/admin/offers/getofferuser', [OffersController::class, 'getofferuser']);
        Route::put('app/admin/offers/checkCarStatus', [OffersController::class, 'checkCarStatus']);
        Route::post('addExternalMaintenanceOrder', [ExternalMaintenanceController::class, 'addExternalMaintenanceOrder']);
        Route::post('addInternalMaintenance', [InternalMaintenanceController::class, 'addInternalMaintenance']);


        //pyment
        Route::post('app/user/payment/makePayment/{bookCarForRentId}', [StripePayment::class,'processPayment']);

        // orders
        Route::post('app/user/orders/bookCarForSale',[CarOrdersController::class,'bookCarForSale']);
        Route::get('getReservedDaysWithCarInfo/{car_id}', [OrderController::class,'getReservedDaysWithCarInfo']);


    });
