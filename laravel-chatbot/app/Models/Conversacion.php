<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Conversacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'session_id',
        'mensaje_usuario',
        'respuesta_bot',
        'fecha_envio'
    ];

    protected $dates = [
        'fecha_envio'
    ];

    protected $casts = [
        'fecha_envio' => 'datetime'
    ];

    // Obtener conversaciones por sesión
    public static function obtenerPorSesion($sessionId)
    {
        return self::where('session_id', $sessionId)
            ->orderBy('fecha_envio', 'asc')
            ->get();
    }

    // Limpiar conversaciones antiguas (más de 24 horas)
    public static function limpiarAntiguos()
    {
        return self::where('fecha_envio', '<', Carbon::now()->subDay())->delete();
    }
}
