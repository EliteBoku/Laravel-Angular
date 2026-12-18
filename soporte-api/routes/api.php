<?php

use Illuminate\Http\Request;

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

// Tus rutas para el CRUD de Tickets:
Route::get('/tickets', 'Api\TicketController@index');
Route::post('/tickets', 'Api\TicketController@store');
Route::get('/tickets/{ticket}', 'Api/TicketController@show');