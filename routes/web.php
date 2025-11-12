<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\Mail\MailController;

Route::get('/send-mail', [MailController::class, 'sendMail']);

Route::get('/send-mail', [MailController::class, 'index'])->name('mail.form');
Route::post('/send-mail', [MailController::class, 'sendMail'])->name('mail.send');
