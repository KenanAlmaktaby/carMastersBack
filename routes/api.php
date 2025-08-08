<?php

use App\Http\Controllers\AccessoryController;
use App\Http\Controllers\AddressController;
use App\Http\Controllers\admin\offers\OffersController;
use App\Http\Controllers\AdminOrderController;
use App\Http\Controllers\AreaController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ComfortController;
use App\Http\Controllers\ExteriorController;
use App\Http\Controllers\ImagesController;
use App\Http\Controllers\LoginRegisterController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\SafetyMeansController;
use App\Http\Controllers\SparePartController;
use App\Http\Controllers\TechnologyController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Logging;


Route::middleware(Logging::class)->group(function () {

    Route::controller(LoginRegisterController::class)->group(function () {
        Route::post('register', 'register');
        Route::post('login', 'login');
        Route::post('loginAdmin', 'loginAdmin');
    });

});

Route::middleware(['auth:sanctum', Logging::class])->group(function () {
    Route::prefix('app/user')->group(function () {

        Route::prefix('cart')->group(function () {
            Route::get('/', [CartController::class, 'getCart']);
            Route::post('/add', [CartController::class, 'addToCart']);
            Route::put('/update/{itemId}', [CartController::class, 'updateCartItem']);
            Route::delete('/remove/{itemId}', [CartController::class, 'removeFromCart']);
        });

        Route::prefix('orders')->group(function () {
            Route::post('/checkout', [OrderController::class, 'checkout']);
            Route::get('/', [OrderController::class, 'getOrders']);
            Route::get('/{orderId}', [OrderController::class, 'getOrder']);
        });

    });

    Route::prefix('app/admin/orders')->group(function () {
        Route::get('/', [AdminOrderController::class, 'getAllOrders']);
        Route::put('/{orderId}/status', [AdminOrderController::class, 'updateOrderStatus']);
    });

    Route::prefix('app/area')->group(function () {

        Route::post('add', [AreaController::class, 'addArea']);
        Route::get('get', [AreaController::class, 'getAreas']);
        Route::put('update/{id}',[AreaController::class,'updateArea']);

    });

    Route::prefix('app/address')->group(function () {

        Route::post('add', [AddressController::class, 'addAddress']);
        Route::get('get', [AddressController::class, 'getMyAddresses']);
        Route::put('update/{addressId}',[AddressController::class,'updateAddress']);
        Route::delete('delete/{addressId}',[AddressController::class,'deleteAddress']);

    });

    Route::prefix('app/brands')->group(function () {

        Route::get('get', [BrandController::class, 'getAllBrands']);

    });

    Route::get('app/admin/offers/saveCarsWithDiscount',[OffersController::class,'saveCarsWithDiscount']);
    Route::put('app/admin/offers/acceptanceAdmin/{carId}',[OffersController::class,'acceptanceAdmin']);
    Route::get('app/admin/offers/getofferuser',[OffersController::class,'getofferuser']);

    Route::prefix('app/cars')->group(function () {

        Route::post('add', [CarController::class, 'addCarForSale']);
        Route::get('get', [CarController::class, 'getAllCars']);
        Route::get('get/{carId}',[CarController::class,'getCarForSaleById']);

    });

    Route::prefix('app/accessories')->group(function () {

        Route::post('add', [AccessoryController::class, 'addAccessory']);
        Route::get('get', [AccessoryController::class, 'getAllAccessories']);
        Route::get('get/{accessoryId}',[AccessoryController::class,'getAccessoryById']);

    });

    Route::prefix('app/spare-parts')->group(function () {

        Route::post('add', [SparePartController::class, 'addSparePart']);
        Route::get('get', [SparePartController::class, 'getAllSpareParts']);
        Route::get('get/{spare_part_id}',[SparePartController::class,'getSparePartById']);

    });

    Route::prefix('app/images')->group(function () {
        Route::post('add', [ImagesController::class, 'addCarImages']);

        Route::post('accessory-images/add', [ImagesController::class, 'addAccessoryImages']);

        Route::post('spare-part-images/add', [ImagesController::class, 'addSparePartImages']);
    });

    Route::prefix('app/safety')->group(function () {
        // Add
        Route::post('add', [SafetyMeansController::class, 'addCarSafetyMeans']);

        // Get
        Route::get('get',[SafetyMeansController::class,'getAllSafetyMeans']);
        // Update routes


        // Delete routes
    });

    Route::prefix('app/comfort')->group(function () {
        // Add routes
        Route::post('add', [ComfortController::class, 'addCarComfort']);

        // Get
        Route::get('get',[ComfortController::class,'getAllComfortSpecifications']);

        // Update routes


        // Delete routes


        // Other authenticated routes
    });

    Route::prefix('app/technology')->group(function () {
        // Add routes
        Route::post('add', [TechnologyController::class, 'addCarTechnology']);

        // Get
        Route::get('get',[TechnologyController::class,'getAllTechnologies']);

        // Update routes


        // Delete routes


        // Other authenticated routes
    });

    Route::prefix('app/exterior')->group(function () {
        // Add routes
        Route::post('add', [ExteriorController::class, 'addCarExterior']);

        // Get
        Route::get('get',[ExteriorController::class,'getAllExteriorEquipments']);

        // Update routes


        // Delete routes


        // Other authenticated routes
    });
});
// Optional: Fallback route for API
Route::fallback(function () {
    return response()->json([
        'success' => false,
        'message' => 'API endpoint not found'
    ], 404);
});
