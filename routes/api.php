<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\LoginController;
use App\Http\Controllers\EquipoBasicasController;
use App\Http\Controllers\EquipoDueloBasicasController;

use App\Http\Controllers\AuthController;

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

Route::group([
    'middleware' => 'api',
    'prefix' => '/auth'

], function ($router) {
    Route::post('login', [AuthController::class, 'login'])->name('login');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('refresh', [AuthController::class, 'refresh'])->name('refresh');
    Route::post('me', [AuthController::class, 'me'])->name('me');
});

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });


Route::post("/usuario/registro", [Logincontroller::class, 'register']);
// Route::post("/usuario/login", [Logincontroller::class, 'login']);
// Route::get("/usuario/logout", [Logincontroller::class, 'logout']);

Route::get("/equipos", [EquipoBasicasController::class, 'index']);
Route::get("/equipos/{id_equipo}", [EquipoBasicasController::class, 'show']);
Route::post("/equipos/create", [EquipoBasicasController::class, 'create']);
Route::post("/equipos/update/{id_equipo}", [EquipoBasicasController::class, 'update']);

Route::get("/duelos", [EquipoDueloBasicasController::class, 'index']);
Route::get("/duelos/equipos", [EquipoDueloBasicasController::class, 'duelos']);
Route::get("/duelos/{id_equipo}", [EquipoDueloBasicasController::class, 'show']);
Route::post("/duelos/create", [EquipoDueloBasicasController::class, 'create']);
Route::post("/duelos/update/{id_equipo}", [EquipoDueloBasicasController::class, 'update']);
Route::get("/duelosSorteo1", [EquipoDueloBasicasController::class, 'primerSorteo']);
Route::get("/duelosSorteo2", [EquipoDueloBasicasController::class, 'segundoSorteo']);
Route::get("/fase3", [EquipoDueloBasicasController::class, 'fase3']);
