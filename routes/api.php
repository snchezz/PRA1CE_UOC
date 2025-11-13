<?php

use Illuminate\Support\Facades\Route;

Route::middleware('api')->get('/ping', fn () => ['status' => 'ok']);
