<?php

use Illuminate\Support\Facades\Route;


Route::middleware(config('local-mail.route_middlewares') ?? ['web'])->group(function () {
    Route::get('/emails-view', [\Rajentrivedi\LocalMail\Controllers\EmailMessageController::class, 'showByEmail'])->name('emails.list');
    Route::resource('emails', \Rajentrivedi\LocalMail\Controllers\EmailMessageController::class);
    Route::get('/download-attachment/{path}', [\Rajentrivedi\LocalMail\Controllers\EmailMessageController::class, 'downloadAttachment'])->name('download.attachment');
});
