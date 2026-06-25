<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\IndividualRegistrationController;

Route::get('/', function () {
    return redirect('/id');
});

Route::get('/jcert', function () {
    return view('index');
});

Route::prefix('{locale}')->whereIn('locale', ['id', 'en', 'ja'])->group(function () {
    Route::get('/', [FrontendController::class, 'home'])->name('home');
    Route::get('/news', [FrontendController::class, 'news'])->name('news.index');
    Route::get('/news/{slug}', [FrontendController::class, 'newsShow'])->name('news.show');
    Route::get('/faqs', [FrontendController::class, 'faqs'])->name('faqs');
    Route::get('/schools', [FrontendController::class, 'schools'])->name('schools');
    Route::get('/locations', [FrontendController::class, 'locations'])->name('locations');
    
    // Individual Registration routes
    Route::get('/registration', [IndividualRegistrationController::class, 'create'])->name('registration.create');
    Route::post('/registration', [IndividualRegistrationController::class, 'store'])->name('registration.store');
    Route::get('/registration/success/{id}', [IndividualRegistrationController::class, 'success'])->name('registration.success');
    Route::get('/registration/verify', [IndividualRegistrationController::class, 'verify'])->name('registration.verify');
    Route::post('/registration/verify', [IndividualRegistrationController::class, 'checkStatus'])->name('registration.check-status');
    Route::post('/registration/upload-payment', [IndividualRegistrationController::class, 'uploadPaymentProof'])->name('registration.upload-payment');

    Route::get('/{slug}', [FrontendController::class, 'page'])->name('page.show');
});
