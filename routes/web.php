<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CompanyController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');





Route::middleware('auth')->group(function () {
    Route::get('/companies/create', [CompanyController::class, 'create'])->name('companyform');
    Route::post('/companies/insert', [CompanyController::class, 'inser_company_data']);
    Route::get('/companies/show', [CompanyController::class, 'showdata'])->name('dashboard');
    Route::get('dashboard', [CompanyController::class, 'showdata'])->name('dashboard');
    Route::get('editcompany/{id}', [CompanyController::class, 'edit']);
    Route::post('companies/update/{id}', [CompanyController::class, 'update_company']);
   
    Route::get('company/status/{id}', [CompanyController::class, 'company_Status']);




    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
