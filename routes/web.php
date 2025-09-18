<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Auth\Middleware\Authenticate;





Auth::routes();



Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
    return to_route('product.index');
});
    Route::resource('product', ProductController::class);
    Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
    Route::get('logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
});

?>
