<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use App\Services\ChatbotService;
use App\Models\Conversacion;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Support\Facades\Session;

class ChatbotController extends Controller
{
    protected $chatbotService;

    public function __construct(ChatbotService $chatbotService)
    {
        $this->chatbotService = $chatbotService;
    }

    /**
     * Mostrar la vista principal del chat
     */
    public function index()
    {
        // Generar session_id único si no existe
        if (!Session::has('chat_session_id')) {
            Session::put('chat_session_id', Str::uuid());
        }

        $sessionId = Session::get('chat_session_id');

        // Obtener historial de la sesión
        $conversaciones = Conversacion::obtenerPorSesion($sessionId);

        return view('chatbot.index', compact('conversaciones', 'sessionId'));
    }

    /**
     * Procesar mensaje del usuario
     */
    public function enviarMensaje(Request $request): JsonResponse
    {
        $request->validate([
            'mensaje' => 'required|string|max:1000'
        ]);

        $mensaje = trim($request->input('mensaje'));
        $sessionId = Session::get('chat_session_id', Str::uuid());

        // Enviar mensaje a FastAPI
        $resultado = $this->chatbotService->enviarMensaje($mensaje);

        if (!$resultado['success']) {
            return response()->json([
                'success' => false,
                'error' => $resultado['error']
            ], 500);
        }

        // Guardar en base de datos
        $conversacion = Conversacion::create([
            'session_id' => $sessionId,
            'mensaje_usuario' => $mensaje,
            'respuesta_bot' => $resultado['respuesta'],
            'fecha_envio' => Carbon::now()
        ]);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $conversacion->id,
                'mensaje_usuario' => $conversacion->mensaje_usuario,
                'respuesta_bot' => $conversacion->respuesta_bot,
                'fecha_envio' => $conversacion->fecha_envio->format('H:i')
            ]
        ]);
    }

    /**
     * Obtener historial de conversaciones
     */
    public function obtenerHistorial(): JsonResponse
    {
        $sessionId = Session::get('chat_session_id');

        if (!$sessionId) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $conversaciones = Conversacion::obtenerPorSesion($sessionId);

        $historial = $conversaciones->map(function ($conv) {
            return [
                'id' => $conv->id,
                'mensaje_usuario' => $conv->mensaje_usuario,
                'respuesta_bot' => $conv->respuesta_bot,
                'fecha_envio' => $conv->fecha_envio->format('H:i')
            ];
        });

        return response()->json([
            'success' => true,
            'data' => $historial
        ]);
    }

    /**
     * Limpiar historial de la sesión actual
     */
    public function limpiarHistorial(): JsonResponse
    {
        $sessionId = Session::get('chat_session_id');

        if ($sessionId) {
            Conversacion::where('session_id', $sessionId)->delete();
        }

        // Generar nueva sesión
        Session::put('chat_session_id', Str::uuid());

        return response()->json([
            'success' => true,
            'message' => 'Historial limpiado correctamente'
        ]);
    }

    /**
     * Verificar estado del servicio FastAPI
     */
    public function verificarServicio(): JsonResponse
    {
        $disponible = $this->chatbotService->verificarConexion();

        return response()->json([
            'success' => true,
            'fastapi_disponible' => $disponible,
            'mensaje' => $disponible ? 'Servicio disponible' : 'Servicio no disponible'
        ]);
    }
}
