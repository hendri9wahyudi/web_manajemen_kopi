<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

Route::get('/cek-db', function () {
    return DB::select('SELECT DATABASE() AS db');
});