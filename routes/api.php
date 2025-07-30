<?php

use App\Http\Controllers\InvoiceInterestSimulateController;
use App\Http\Controllers\ReplicateInvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/ping', function (Request $request) {
    return response()->json(['pong' => true]);
});

Route::post('/invoices/{id}/replicate', [ReplicateInvoiceController::class, 'replicate']);
Route::get('/invoices/{id}/simulate-interest',[InvoiceInterestSimulateController::class, 'simulateInterest']);
