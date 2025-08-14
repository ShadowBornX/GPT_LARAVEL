<?php

use App\Http\Controllers\ChatbotController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/chatbot');
});

// Rutas del Chatbot
Route::prefix('chatbot')->group(function () {
    Route::get('/', [ChatbotController::class, 'index'])->name('chatbot.index');
    Route::post('/enviar', [ChatbotController::class, 'enviarMensaje'])->name('chatbot.enviar');
    Route::get('/historial', [ChatbotController::class, 'obtenerHistorial'])->name('chatbot.historial');
    Route::delete('/limpiar', [ChatbotController::class, 'limpiarHistorial'])->name('chatbot.limpiar');
    Route::get('/estado', [ChatbotController::class, 'verificarServicio'])->name('chatbot.estado');
});
