<?php

use Illuminate\Support\Facades\Route;

Route::get('/health', function () {
  return response()->json([
      'module' => 'tet-ott',
      'message' => 'Tet Ott routes are loaded successfully!',
  ]);
});
