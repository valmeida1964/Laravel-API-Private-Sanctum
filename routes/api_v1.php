<?php

use App\Http\Controllers\Api\V1\MainController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;

Route::get('/mysql', function(){
    try {
        DB::connection()->getPdo();
        return response()->json(['message' => 'MySql connection with success'], 200);
    } catch (\Exception $e) {
        return response()->json([
            'message' => 'MySql connection failed',
            'error' => $e->getMessage()
        ], 500);
    }
});

Route::get('/status', [MainController::class, 'status']);

Route::get('/categories', [MainController::class, 'listCategories']);
Route::get('/products',   [MainController::class, 'listProducts']);
Route::get('/movements',  [MainController::class, 'listMovements']);

Route::get('/categories/{id}',  [MainController::class, 'getCategory']);
Route::get('/products/{id}',    [MainController::class, 'getProduct']);

Route::get('/categories/{id}/products',              [MainController::class, 'getProductByCategory']);
Route::get('/movements/ordered/{field}/{direction}', [MainController::class, 'listMovementsOrdered']);

Route::post('/categories/create', [MainController::class, 'createCategory']);
Route::post('/products/create',   [MainController::class, 'createProduct']);
Route::post('/movements/create',  [MainController::class, 'createMovement']);

Route::put('/categories/{id}/update', [MainController::class, 'updateCategory']);
Route::put('/products/{id}/update',   [MainController::class, 'updateProduct']);
Route::put('/movements/{id}/update',  [MainController::class, 'updateMovement']);

Route::delete('/movements/{id}/delete',  [MainController::class, 'deleteMovement']);
Route::delete('/products/{id}/delete',   [MainController::class, 'deleteProduct']);
Route::delete('/categories/{id}/delete', [MainController::class, 'deleteCategory']);


