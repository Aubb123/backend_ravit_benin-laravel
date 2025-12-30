<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\VerifyEmailController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;

// Route::middleware('guest')->group(function () {
//     Route::get('register', [RegisteredUserController::class, 'create'])
//         ->name('register');

//     Route::post('register', [RegisteredUserController::class, 'store']);

//     Route::get('login', [AuthenticatedSessionController::class, 'create'])
//         ->name('login');

//     Route::post('login', [AuthenticatedSessionController::class, 'store']);

//     Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
//         ->name('password.request');

//     Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
//         ->name('password.email');

//     Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
//         ->name('password.reset');

//     Route::post('reset-password', [NewPasswordController::class, 'store'])
//         ->name('password.store');
// });

// Route::middleware('auth')->group(function () {
//     Route::get('verify-email', EmailVerificationPromptController::class)
//         ->name('verification.notice');

//     Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
//         ->middleware(['signed', 'throttle:6,1'])
//         ->name('verification.verify');

//     Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
//         ->middleware('throttle:6,1')
//         ->name('verification.send');

//     Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
//         ->name('password.confirm');

//     Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

//     Route::put('password', [PasswordController::class, 'update'])->name('password.update');

//     Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
//         ->name('logout');
// });

Route::controller(AuthController::class)->group(function () {
    // Guest
    Route::middleware('guest')->group(function () {
        // Routes liée au système d'inscription et de connexion
        Route::get('/register', 'register')->name('register');
        Route::post('/register/store', 'register_store')->name('register.store');
        Route::get('/login', 'login')->name('login');
        Route::post('/login/store', 'login_store')->name('login.store');
        // Routes liée au système de mot de passe oublié 
        Route::get('/forgot-password', 'password_forgot')->middleware('throttle:5,1')->name('password.forgot');
        Route::post('/send/link', 'password_send_link')->middleware('throttle:5,1')->name('password.send.link');
        Route::get('/reset-password/{token}/{email}/{user_id}', 'password_edit_new_password')->middleware('throttle:5,1')->name('password.edit.new.password');
        Route::put('/update/new/password', 'password_update_new_password')->middleware('throttle:5,1')->name('password.update.new.password');
    });

    // Auth
    Route::middleware('auth')->group(function () {
        // Routes de déconnexion
        Route::post('/logout', 'logout')->name('logout');
        // Routes liée au système d'activation de compte
        Route::middleware('verifyUserAccount')->group(function () { // Middleware qui vérifie si le compte de l'utilisateur est belle et actif ($user->etat == true)
            Route::get('/verify-email', 'email_verifie')->name('email.verifie');
            Route::post('/email/verification-notification', 'email_resend')->middleware('throttle:5,1')->name('email.resend');
            Route::put('/change', 'email_change')->middleware('throttle:5,1')->name('email.change');
        });
    });
    
    // Route compte bloqué
    Route::get('/account/blocked', 'account_blocked')->name('account.blocked');
    // Route d'activation de compte
    Route::get('/confirm/{token}/{email}/{user_id}', 'email_confirm')->middleware(['signed', 'throttle:5,1'])->name('email.confirm');

});
