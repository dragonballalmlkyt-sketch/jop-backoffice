<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JopApplicationController;
use App\Http\Controllers\JopCategoryController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JobVacancyController;
use App\Http\Controllers\CompanyController;







Route::middleware(['auth', 'role:admin,company-owner'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');


    Route::resource('/job-vacancies', JobVacancyController::class)->names('job-vacancies');
    Route::put('/job-vacancies/{id}/restore', [JobVacancyController::class, 'restore'])->name('job-vacancies.restore');


    Route::resource('/job-applications', JopApplicationController::class)->names('job-applications');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});



// comopany owner routes
Route::middleware(['auth', 'role:company-owner'])->group(function () {
    Route::get('/mycompany', [CompanyController::class, 'show'])->name('mycompany.show');
    Route::get('/mycompany/edit', [CompanyController::class, 'edit'])->name('mycompany.edit');
    Route::put('/mycompany', [CompanyController::class, 'update'])->name('mycompany.update');



});


// admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('/users', UserController::class)->names('users');
    Route::put('/users/{id}/restore', [UserController::class, 'restore'])->name('users.restore');
    
    

    Route::resource('/job-categories', JopCategoryController::class)->names('job-categories');
    Route::put('/job-categories/{id}/restore', [JopCategoryController::class, 'restore'])->name('job-categories.restore');

    Route::resource('/companies', CompanyController::class)->names('companies');
    Route::put('/companies/{id}/restore', [CompanyController::class, 'restore'])->name('companies.restore');


});


require __DIR__.'/auth.php';
