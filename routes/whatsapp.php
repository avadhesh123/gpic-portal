<?php

use App\Http\Controllers\WhatsappController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| WhatsApp Routes
|--------------------------------------------------------------------------
| Add this to your web.php:  require __DIR__.'/whatsapp.php';
|
*/

Route::middleware(['auth', 'school.scope'])->group(function () {

    // Settings (admin only)
    Route::middleware('role:super_admin,admin')->group(function () {
        Route::get('/whatsapp/settings', [WhatsappController::class, 'settings'])->name('whatsapp.settings');
        Route::post('/whatsapp/settings', [WhatsappController::class, 'saveSettings'])->name('whatsapp.save-settings');
        Route::post('/whatsapp/test-api', [WhatsappController::class, 'testApi'])->name('whatsapp.test-api');
    });

    // Send actions (admin + teacher)
    Route::middleware('role:super_admin,admin,teacher')->group(function () {
        Route::post('/whatsapp/send-fee-reminder', [WhatsappController::class, 'sendFeeReminder'])->name('whatsapp.send-fee-reminder');
        Route::post('/whatsapp/send-notice', [WhatsappController::class, 'sendNotice'])->name('whatsapp.send-notice');
    });

    // Log wa.me click (any authenticated user)
    Route::post('/whatsapp/log-wame', function (\Illuminate\Http\Request $request) {
        \App\Models\WhatsappLog::create([
            'school_id' => session('school_id'),
            'type' => $request->input('type', 'general'),
            'recipient_phone' => $request->input('phone', ''),
            'recipient_name' => $request->input('name', ''),
            'method' => 'wame',
            'status' => 'sent',
        ]);
        return response()->json(['ok' => true]);
    })->name('whatsapp.log-wame');
});
