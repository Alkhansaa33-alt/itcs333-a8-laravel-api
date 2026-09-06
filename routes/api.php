<?php

use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;

// ITCS333 A8 starter — REST API routes for items.
// The autograder expects: GET/POST /api/items and GET/PUT/DELETE /api/items/{id}.
//
// TODO: implement ItemController, then keep this resource route.
Route::apiResource('items', ItemController::class);
