<?php

use Illuminate\Support\Facades\Route;
use App\Models\Permit;

Route::get('/health', function () {
    return [
        'status' => 'ok',
        'application' => 'Pointless Permits'
    ];
});

Route::get('/permits', function() {
    return Permit::orderBy('id')->get();
});