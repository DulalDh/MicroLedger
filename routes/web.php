<?php

use App\Http\Controllers\LoanController;
use App\Http\Controllers\MemberController;
use App\Http\Middleware\SetDashboardLocale;
use Illuminate\Support\Facades\Route;

Route::middleware(SetDashboardLocale::class)->group(function (): void {
    Route::redirect('/', '/dashboard')->name('home');
    Route::view('/dashboard', 'dashboard.index')->name('dashboard');

    Route::get('/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/members/{id}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/members/{id}', [MemberController::class, 'update'])->name('members.update');
    Route::patch('/members/{id}/status', [MemberController::class, 'toggleStatus'])->name('members.toggle-status');
    Route::get('/members/{member}/loans', [LoanController::class, 'index'])->name('loans.index');
    Route::get('/members/{id}', [MemberController::class, 'show'])->name('members.show');
});
