<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Requestor\DashboardController as RequestorDashboard;
use App\Http\Controllers\Requestor\RequestController;
use App\Http\Controllers\Requestor\QueueController;
use App\Http\Controllers\Requestor\ProfileController as RequestorProfile;
use App\Http\Controllers\ItStaff\DashboardController as StaffDashboard;
use App\Http\Controllers\ItStaff\TaskController;
use App\Http\Controllers\ItStaff\ManualRequestController;
use App\Http\Controllers\ItStaff\StatusController;
use App\Http\Controllers\ItStaff\ProfileController as StaffProfile;
use App\Http\Controllers\ItHead\AccountController;
use App\Http\Controllers\ItHead\ReportController;
use App\Http\Controllers\ItHead\RequestTypeController;
use App\Http\Controllers\DisplayBoardController;
use App\Http\Controllers\ItStaff\AnnouncementController;


// ── Auth ─────────────────────────────────────────────────────
Route::get('/',        [LoginController::class, 'show'])->name('login');
Route::get('/login',   [LoginController::class, 'show']);
Route::post('/login',  [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// ── Display Board (no login required) ────────────────────────
Route::get('/display-board', [DisplayBoardController::class, 'index'])
    ->name('display.board');

// ── Requestor Portal ─────────────────────────────────────────
Route::prefix('requestor')
    ->name('requestor.')
    ->middleware('auth.requestor')
    ->group(function () {

    Route::get('/dashboard',                [RequestorDashboard::class, 'index'])->name('dashboard');

    Route::get('/submit',                   [RequestController::class,  'create'])->name('submit');
    Route::post('/submit',                  [RequestController::class,  'store'])->name('submit.post');
    Route::patch('/request/{id}/cancel',    [RequestController::class, 'cancel'])->name('cancel');

    Route::get('/queue',                    [QueueController::class,    'index'])->name('queue');
    
    Route::get('/history',                  [RequestController::class,  'history'])->name('history');
    Route::get('/profile',                  [RequestorProfile::class,   'index'])->name('profile');
    Route::patch('/profile',                [RequestorProfile::class,   'update'])->name('profile.update');

});

// ── IT Staff Portal ──────────────────────────────────────────
Route::prefix('it-staff')
    ->name('staff.')
    ->middleware('auth.itstaff')
    ->group(function () {

    Route::get('/dashboard',                [StaffDashboard::class, 'index'])->name('dashboard');
    Route::patch('/status',                 [StatusController::class, 'update'])->name('status');

    Route::get('/queue',                    [TaskController::class, 'queue'])->name('queue');
    Route::post('/tasks/{id}/accept',       [TaskController::class, 'accept'])->name('accept');
    Route::post('/tasks/{id}/complete',     [TaskController::class, 'complete'])->name('complete');
    Route::post('/tasks/{id}/escalate',     [TaskController::class, 'escalate'])->name('escalate');
    Route::patch('/tasks/{id}/remarks',     [TaskController::class, 'remarks'])->name('remarks');
    Route::get('/history',                  [TaskController::class, 'history'])->name('history');

    Route::get('/profile',                  [StaffProfile::class,   'index'])->name('profile');
    Route::patch('/profile',                [StaffProfile::class,   'update'])->name('profile.update');

    Route::get('/manual-request',           [ManualRequestController::class, 'index'])->name('manual');
    Route::post('/manual-request',          [ManualRequestController::class, 'store'])->name('manual.store');

    Route::get('/announcements',            [AnnouncementController::class, 'index'])->name('announcements');

    // ── IT Head Only ─────────────────────────────────────────
    Route::middleware('auth.ithead')->group(function () {

        Route::get('/accounts',                        [AccountController::class,     'index'])->name('accounts');
        Route::post('/accounts',                       [AccountController::class,     'store'])->name('accounts.store');
        Route::patch('/accounts/{id}',                 [AccountController::class,     'update'])->name('accounts.update');
        Route::patch('/accounts/{id}/reset-password',  [AccountController::class,     'resetPassword'])->name('accounts.password');
        Route::delete('/accounts/{id}',                [AccountController::class,     'destroy'])->name('accounts.delete');

        Route::get('/all-requests',                    [ReportController::class,      'allRequests'])->name('all-requests');
        Route::patch('/all-requests/{id}/reassign',    [ReportController::class,      'reassign'])->name('reassign');
        Route::get('/reports',                         [ReportController::class,      'index'])->name('reports');

        Route::get('/request-types',                   [RequestTypeController::class, 'index'])->name('request-types');
        Route::post('/request-types',                  [RequestTypeController::class, 'store'])->name('request-types.store');
        Route::patch('/request-types/{id}',            [RequestTypeController::class, 'update'])->name('request-types.update');

        Route::get('/departments',                     [\App\Http\Controllers\ItHead\DepartmentController::class, 'index'])->name('departments');
        Route::post('/departments',                    [\App\Http\Controllers\ItHead\DepartmentController::class, 'store'])->name('departments.store');
        Route::patch('/departments/{id}',              [\App\Http\Controllers\ItHead\DepartmentController::class, 'update'])->name('departments.update');
        Route::delete('/departments/{id}',             [\App\Http\Controllers\ItHead\DepartmentController::class, 'destroy'])->name('departments.delete');

        Route::post('/announcements',                  [AnnouncementController::class, 'store'])->name('announcements.store');
        Route::patch('/announcements/{id}/toggle',     [AnnouncementController::class, 'toggle'])->name('announcements.toggle');
        Route::delete('/announcemets/{id}',            [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    });

});