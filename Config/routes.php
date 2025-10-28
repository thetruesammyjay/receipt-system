<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReceiptController;

/*
|--------------------------------------------------------------------------
| Receipt Routes
|--------------------------------------------------------------------------
|
| Here are all the routes for the receipt generation system
|
*/

Route::prefix('receipts')->name('receipts.')->group(function () {
    
    // List all receipts
    Route::get('/', [ReceiptController::class, 'index'])->name('index');
    
    // Create new receipt
    Route::get('/create', [ReceiptController::class, 'create'])->name('create');
    Route::post('/', [ReceiptController::class, 'store'])->name('store');
    
    // View receipt
    Route::get('/{receipt}', [ReceiptController::class, 'show'])->name('show');
    
    // Edit receipt
    Route::get('/{receipt}/edit', [ReceiptController::class, 'edit'])->name('edit');
    Route::put('/{receipt}', [ReceiptController::class, 'update'])->name('update');
    
    // Delete receipt
    Route::delete('/{receipt}', [ReceiptController::class, 'destroy'])->name('destroy');
    
    // Preview receipt (HTML)
    Route::get('/{receipt}/preview', [ReceiptController::class, 'preview'])->name('preview');
    
    // Download PDF
    Route::get('/{receipt}/download', [ReceiptController::class, 'downloadPDF'])->name('download');
    
    // Send to customer
    Route::post('/{receipt}/send-customer', [ReceiptController::class, 'sendToCustomer'])->name('send-customer');
    
    // Send to tax officer
    Route::post('/{receipt}/send-tax-officer', [ReceiptController::class, 'sendToTaxOfficer'])->name('send-tax-officer');
    
    // Bulk generate from orders
    Route::post('/bulk-generate', [ReceiptController::class, 'bulkGenerate'])->name('bulk-generate');
    
});
