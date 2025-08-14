<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class ChatbotService
{
    protected $client;
    protected $fastApiUrl;
    protected $endpoint;

    public function __construct()
    {
        $this->client = new Client([
            'timeout' => 30,
            'connect_timeout' => 10,
        ]);

        $this->fastApiUrl = env('FASTAPI_URL', 'http://localhost:8000');
        $this->endpoint = env('FASTAPI_ENDPOINT', '/consulta');
    }

    /**
     * Enviar mensaje al chatbot FastAPI
     */
    public function enviarMensaje(string $mensaje): array
    {
        try {
            Log::info("Enviando mensaje a FastAPI: {$mensaje}");

            $response = $this->client->post($this->fastApiUrl . $this->endpoint, [
                'json' => [
                    'texto' => $mensaje
                ],
                'headers' => [
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ]
            ]);

            $statusCode = $response->getStatusCode();
            $body = json_decode($response->getBody()->getContents(), true);

            if ($statusCode === 200 && isset($body['respuesta'])) {
                Log::info("Respuesta recibida de FastAPI: {$body['respuesta']}");
                return [
                    'success' => true,
                    'respuesta' => $body['respuesta'],
                    'error' => null
                ];
            }

            return [
                'success' => false,
                'respuesta' => null,
                'error' => 'Respuesta inválida del servidor'
            ];
        } catch (RequestException $e) {
            Log::error("Error conectando con FastAPI: " . $e->getMessage());

            return [
                'success' => false,
                'respuesta' => null,
                'error' => 'Error de conexión con el chatbot. Por favor, intenta nuevamente.'
            ];
        }
    }

    /**
     * Verificar si FastAPI está disponible
     */
    public function verificarConexion(): bool
    {
        try {
            $response = $this->client->get($this->fastApiUrl . '/docs', [
                'timeout' => 5
            ]);
            return $response->getStatusCode() === 200;
        } catch (RequestException $e) {
            return false;
        }
    }
}
