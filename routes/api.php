<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\TechController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\MainInfoController;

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

// Public routes
Route::get('/skills', [SkillController::class, 'index']);
Route::get('/skills-with-techs', [SkillController::class, 'skillsWithTechs']);
Route::get('/techs', [TechController::class, 'index']);
Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects-with-techs', [ProjectController::class, 'projectsWithTechs']);
Route::post('/messages', [ContactMessageController::class, 'store']);
Route::get('/main-info', [MainInfoController::class, 'index']);

// Protected routes (Admin only)
Route::middleware(['auth:sanctum'])->group(function () {
    // Skills
    Route::post('/skills', [SkillController::class, 'store']);
    Route::put('/skills/{id}', [SkillController::class, 'update']);
    Route::delete('/skills/{id}', [SkillController::class, 'destroy']);

    // Techs
    Route::post('/techs', [TechController::class, 'store']);
    Route::put('/techs/{id}', [TechController::class, 'update']);
    Route::delete('/techs/{id}', [TechController::class, 'destroy']);

    // Projects
    Route::post('/projects', [ProjectController::class, 'store']);
    Route::put('/projects/{id}', [ProjectController::class, 'update']);
    Route::delete('/projects/{id}', [ProjectController::class, 'destroy']);

    // Contact Messages
    Route::get('/messages', [ContactMessageController::class, 'index']);
    Route::delete('/messages/{id}', [ContactMessageController::class, 'destroy']);

    // Main Info
    Route::put('/main-info', [MainInfoController::class, 'update']);
});
