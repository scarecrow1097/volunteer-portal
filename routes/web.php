<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\OpportunityController;
use App\Http\Controllers\Volunteer\RegistrationController;

Route::get('/', [HomeController::class, 'index']);
Route::get('/home', [HomeController::class, 'index']);
Route::get('/contact', [ContactController::class, 'index']);
Route::get('/about', AboutController::class);
Route::get('/opportunities', [OpportunityController::class, 'index']);
Route::get('/opportunities/{id}', [OpportunityController::class, 'show']);
Route::get('/opportunities/{id}/register', [RegistrationController::class, 'create'])
    ->whereNumber('id')
    ->name('opportunities.register.create');
Route::post('/opportunities/{id}/register', [RegistrationController::class, 'store'])
    ->whereNumber('id')
    ->name('opportunities.register.store');
