<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ContactMessageController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\ProjectController;
use App\Http\Controllers\Api\SkillController;
use Illuminate\Support\Facades\Route;

Route::prefix('portfolio')->as('portfolio.')->group(function (): void {
    Route::get('/profile', [PortfolioController::class, 'profile'])->name('profile');
    Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
    Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
    Route::get('/projects/{slug}', [PortfolioController::class, 'projectDetail'])->name('project-detail');
    Route::get('/experiences', [PortfolioController::class, 'experiences'])->name('experiences');
    Route::get('/certificates', [PortfolioController::class, 'certificates'])->name('certificates');
    Route::post('/messages', [ContactMessageController::class, 'storeMessage'])
        ->middleware('throttle:contact-message')
        ->name('messages.store');
});

Route::post('/login', [AuthController::class, 'loginPortfolio'])->middleware('throttle:api-login');
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth:sanctum', 'abilities:manage:projects', 'can:manage-projects']);

Route::middleware(['auth:sanctum', 'abilities:manage:projects', 'can:manage-projects'])->group(function (): void {
    Route::get('/admin/projects', [ProjectController::class, 'adminIndex']);
    Route::post('/admin/projects/{project}/restore', [ProjectController::class, 'restore'])->whereNumber('project');
    Route::apiResource('/admin/projects', ProjectController::class)->except(['index', 'create', 'edit']);
    Route::apiResource('/admin/skills', SkillController::class)->except(['create', 'edit']);
});

Route::prefix('v1')->group(function (): void {
    Route::get('/projects', [ProjectController::class, 'index']);
    Route::get('/projects/{project}', [ProjectController::class, 'show']);
    Route::post('/messages', [ContactMessageController::class, 'store'])
        ->middleware('throttle:contact-message');

    Route::post('/auth/login', [AuthController::class, 'login'])
        ->middleware('throttle:api-login');
    Route::post('/auth/logout', [AuthController::class, 'logout'])
        ->middleware(['auth:sanctum', 'abilities:manage:projects', 'can:manage-projects']);

    Route::middleware(['auth:sanctum', 'abilities:manage:projects', 'can:manage-projects'])->group(function (): void {
        Route::get('/admin/projects', [ProjectController::class, 'adminIndex']);
        Route::post('/admin/projects/{project}/restore', [ProjectController::class, 'restore'])->whereNumber('project');
        Route::apiResource('/admin/projects', ProjectController::class)
            ->except(['index', 'create', 'edit'])
            ->names('api.admin.projects');
        Route::apiResource('/admin/skills', SkillController::class)
            ->except(['create', 'edit'])
            ->names('api.v1.admin.skills');
    });
});
