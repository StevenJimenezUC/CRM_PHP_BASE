<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\extapi\ApiExample;

Route::get('extapi/apiExample/{id}', [ApiExample::class, 'show']);
Route::post('extapi/apiExample', [ApiExample::class, 'store']);
Route::put('extapi/apiExample/{id}', [ApiExample::class, 'update']);
Route::delete('extapi/apiExample/{id}', [ApiExample::class, 'destroy']);
