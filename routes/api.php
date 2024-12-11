<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});
Route::post('login','API\LoginController@login');
Route::post('register','API\LoginController@register');
Route::get('/products/inventory', 'API\GetProductsController@getByInventoryName');
//Route::get('/products/{id}/inventory/back', 'API\GetProductsController@backFromsalesToInv');
Route::post('/products/{id}/quantity-from-sales','API\GetProductsController@getProductQuantityFromSales');
Route::post('/products/{ppid}/update-last-sales-quantity','API\GetProductsController@updateLastSalesQuantity');
Route::get('/process-products/sales-quantity','API\GetProductsController@getProductsBySalesQuantity');
 //Route::resource('products', 'API\ProductController');
 
Route::middleware('auth:api')->group(function () {
    Route::resource('products', 'API\ProductController');
});

