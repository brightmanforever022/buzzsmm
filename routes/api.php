<?php

use App\Http\Controllers\Admin\ApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Route::group(['middleware' => ['throttle:none']], function () {
//     Route::post('/v2', [ApiController::class, 'index']);
// });

Route::post('/v2', [ApiController::class, 'index'])->withoutMiddleware(['throttle:api']);

Route::get('update_currency_id', [ApiController::class, 'UpdateCurrencyId']);

