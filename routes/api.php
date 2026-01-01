<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

// Route::apiResource("items", ItemController::class)->only("index","store");

Route::get("items/index",  [ItemController::class,"index"]);
Route::post("items/store", [ItemController::class,"store"]);