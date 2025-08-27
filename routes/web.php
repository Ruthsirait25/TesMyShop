<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

Route::get('/', fn() => redirect()->route('products.index'));

Route::prefix('products')->group(function(){
    Route::get('/', [ProductController::class,'index'])->name('products.index');
    Route::get('create', [ProductController::class,'create'])->name('products.create');
    Route::post('/', [ProductController::class,'store'])->name('products.store');
    Route::get('{id}/edit', [ProductController::class,'edit'])->name('products.edit');
    Route::put('{id}', [ProductController::class,'update'])->name('products.update');
    Route::delete('{id}', [ProductController::class,'destroy'])->name('products.destroy');

    // optional: toggle status
    Route::post('{id}/toggle-status', [ProductController::class,'toggleStatus'])->name('products.toggleStatus');
});
