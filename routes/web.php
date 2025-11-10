<?php

use App\Http\Controllers\KomentarController;
use Illuminate\Support\Facades\Route;





Route::get('/', [KomentarController::class, 'index']);

// storage link manual
Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    return 'storage:link berhasil di jalankan';
});



// config:cache
Route::get('/config-cache', function (){
    Artisan::call('config:cache');
    return 'config:cache berhasil di jalankan';
});


// cache:clear
Route::get('/config-clear', function (){
    Artisan::call('config:clear');
    return 'config:clear berhasil di jalankan';
});

