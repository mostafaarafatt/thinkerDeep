<?php

use App\Http\Controllers\InvoiceInterestSimulateController;
use App\Http\Controllers\ReplicateInvoiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', fn(Request $request) => $request->user())->middleware('auth:sanctum');

Route::get('/ping', fn(Request $request) => response()->json(['pong' => true]));

Route::post('/invoices/{id}/replicate', [ReplicateInvoiceController::class, 'replicate']);
Route::get('/invoices/{id}/simulate-interest',[InvoiceInterestSimulateController::class, 'simulateInterest']);
