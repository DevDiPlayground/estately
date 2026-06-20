<?php

use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Dashboard\InquiryController as DashboardInquiryController;
use App\Http\Controllers\Dashboard\PropertyController as DashboardPropertyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\PropertyController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/properties', [PropertyController::class, 'index'])->name('properties.index');
Route::get('/properties/{property}', [PropertyController::class, 'show'])->name('properties.show');

Route::post('/inquiries', [InquiryController::class, 'store'])->name('inquiries.store');

Route::prefix('manage')->name('dashboard.')->group(function (): void {
    Route::get('/', [DashboardController::class, 'index'])->name('index');

    Route::get('/properties/create', [DashboardPropertyController::class, 'create'])->name('properties.create');
    Route::post('/properties', [DashboardPropertyController::class, 'store'])->name('properties.store');
    Route::get('/properties/{property}/edit', [DashboardPropertyController::class, 'edit'])->name('properties.edit');
    Route::put('/properties/{property}', [DashboardPropertyController::class, 'update'])->name('properties.update');
    Route::delete('/properties/{property}', [DashboardPropertyController::class, 'destroy'])->name('properties.destroy');

    Route::get('/inquiries', [DashboardInquiryController::class, 'index'])->name('inquiries.index');
});
