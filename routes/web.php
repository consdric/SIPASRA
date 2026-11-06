<?php

use App\Http\Controllers\Apps\PermissionManagementController;
use App\Http\Controllers\Apps\RoleManagementController;
use App\Http\Controllers\Apps\UserManagementController;
use App\Http\Controllers\Auth\SocialiteController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Master\BuildingController;
use App\Http\Controllers\Master\FacilityTypeController;
use App\Http\Controllers\Master\RoomController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\WorkLogController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Modul Pengaduan / Tiket
    Route::resource('tickets', TicketController::class);
    Route::post('tickets/{ticket}/verify', [TicketController::class, 'verify'])->name('tickets.verify');
    Route::post('tickets/{ticket}/assign', [TicketController::class, 'assign'])->name('tickets.assign');
    Route::post('tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.update-status');
    Route::post('tickets/{ticket}/work-logs', [WorkLogController::class, 'store'])->name('tickets.work-logs.store');

    // Modul Laporan
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/export/excel', [ReportController::class, 'exportExcel'])->name('reports.export.excel');
    Route::get('reports/print', [ReportController::class, 'print'])->name('reports.print');

    // Modul Master Data
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('buildings', BuildingController::class)->except(['create', 'show', 'edit']);
        Route::resource('rooms', RoomController::class)->except(['create', 'show', 'edit']);
        Route::resource('facility-types', FacilityTypeController::class)->except(['create', 'show', 'edit']);
    });

    // Dependent dropdown API route
    Route::get('api/buildings/{building}/rooms', [RoomController::class, 'getByBuilding'])->name('api.buildings.rooms');

    // Profile & Password
    Route::get('profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    // User Management (Existing Metronic)
    Route::name('user-management.')->group(function () {
        Route::resource('/user-management/users', UserManagementController::class);
        Route::resource('/user-management/roles', RoleManagementController::class);
        Route::resource('/user-management/permissions', PermissionManagementController::class);
    });

});

Route::get('/error', function () {
    abort(500);
});

Route::get('/auth/redirect/{provider}', [SocialiteController::class, 'redirect']);

require __DIR__ . '/auth.php';
