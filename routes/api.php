<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\MetricsController;
use App\Http\Controllers\StatusController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\VisitController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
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

Route::get('/verificarAPI', fn() => ['status' => 'ok', 'ts' => now()]);

Route::post('/auth/login', [AuthController::class, 'login']);


Route::middleware('auth:sanctum')->group(function () {
    //REMOVER LOS TOKENS
    Route::get('/auth/permisos', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);
    Route::post('/auth/logout-all', [AuthController::class, 'logoutAll']);

    //CLIENTES
    Route::middleware('role:Admin,Supervisor')->group(function () {
        Route::get('/clients', [ClientController::class, 'index']);
        Route::post('/clients', [ClientController::class, 'store']);
        Route::get('/clients/{client}', [ClientController::class, 'show']);
        Route::put('/clients/{client}', [ClientController::class, 'update']);
        Route::delete('/clients/{client}', [ClientController::class, 'destroy']);
    });

    //USUARIOS
    Route::middleware('role:Admin')->group(function () {
        Route::get('/users',                 [UsersController::class, 'index']);
        Route::post('/users',                [UsersController::class, 'store']);
        Route::get('/users/{user}',          [UsersController::class, 'show']);
        Route::put('/users/{user}',          [UsersController::class, 'update']);
        Route::patch('/users/{user}/password', [UsersController::class, 'updatePassword']);
        Route::patch('/users/{user}/status', [UsersController::class, 'descStatus']); 
        Route::delete('/users/{user}',       [UsersController::class, 'destroy']);      
    });

    //TENICOS ASIGNADOS
    Route::middleware('role:Admin,Supervisor')->group(function () {
        Route::post('/supervisors/{supervisor}/technicians', [UsersController::class, 'assignTechnicians']);
        Route::get('/supervisors/{supervisor}/technicians',  [UsersController::class, 'listTechnicians']);
    });


    //  Visitas
    Route::middleware('role:Admin,Supervisor,Tecnico')->group(function () {
        Route::get('/visits', [VisitController::class, 'index']); 
        Route::post('/visits', [VisitController::class, 'store']); 
        Route::put('/visits/{visit}', [VisitController::class, 'update']);
        Route::get('/visits/{visit}',          [VisitController::class, 'show']);
        Route::delete('/visits/{visit}', [VisitController::class, 'destroy']);
        
        
        Route::post('/visits/{visit}/notify', [VisitController::class, 'notify']);
    });

    //ESTATUS
    Route::middleware('role:Admin,Supervisor')->group(function () {
        Route::get('/status', [StatusController::class, 'index']);
    });

    //VER VISITAS POR TECNICO

    Route::middleware('role:Tecnico,admin,supervisor')->group(function () {
        Route::get('/technicians/me/visits-today', [VisitController::class, 'todayForMe']);
        Route::post('/visits/{visit}/checkin', [VisitController::class, 'checkIn']);
        Route::post('/visits/{visit}/checkout', [VisitController::class, 'checkOut']);
        Route::post('/visits/{visit}/events', [VisitController::class, 'addEvent']);
    });

    //DASHBOARD
    Route::middleware('auth:sanctum')->get('/metrics/summary', [MetricsController::class, 'summary']);
});
