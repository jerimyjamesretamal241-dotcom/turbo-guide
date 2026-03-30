<?php

/**
 * Laravel API Routes for Philippine Address Selector
 * Add these routes to: routes/api.php
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AddressController;

Route::prefix('address')->group(function () {
    // Get all regions
    Route::get('regions', [AddressController::class, 'getRegions']);

    // Get provinces by region code
    Route::get('provinces', [AddressController::class, 'getProvinces']);

    // Get cities by province code
    Route::get('cities', [AddressController::class, 'getCities']);

    // Get barangays by city code
    Route::get('barangays', [AddressController::class, 'getBarangays']);

    // Get full address by all codes
    Route::get('full-address', [AddressController::class, 'getFullAddress']);
});
