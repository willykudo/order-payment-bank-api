<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin/v1')->name('admin.v1.')->group(function () {
    require __DIR__ . '/admin/auth/admin.php';
});

Route::prefix('common/v1')->name('common.v1')->group(function () {
    require __DIR__ . '/common/auth/common.php';
});

Route::prefix('customer/v1')->name('customer.v1')->group(function () {
    require __DIR__ . '/customer/auth/customer.php';
});