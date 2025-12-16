<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ExternalApiController extends Controller
{
    /**
     * Get data from external API (ejemplo: frases motivacionales)
     */
    public function index()
    {
        try {
            // Usando API de frases motivacionales gratuita
            $response = Http::get('https://api.quotable.io/random');

            if ($response->successful()) {
                $data = $response->json();
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'quote' => $data['content'] ?? '',
                        'author' => $data['author'] ?? 'Desconocido',
                    ]
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos de la API externa'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al conectar con la API externa',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Alternativa: Get weather data (si se configura)
     */
    public function weather()
    {
        $apiKey = env('EXTERNAL_API_KEY');
        $city = 'Quito';

        if (!$apiKey) {
            return response()->json([
                'success' => false,
                'message' => 'API key no configurada'
            ], 500);
        }

        try {
            $response = Http::get(env('EXTERNAL_API_URL') . '/weather', [
                'q' => $city,
                'appid' => $apiKey,
                'units' => 'metric',
                'lang' => 'es'
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                return response()->json([
                    'success' => true,
                    'data' => [
                        'city' => $data['name'] ?? $city,
                        'temperature' => $data['main']['temp'] ?? 0,
                        'description' => $data['weather'][0]['description'] ?? '',
                    ]
                ], 200);
            }

            return response()->json([
                'success' => false,
                'message' => 'Error al obtener datos del clima'
            ], 500);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error al conectar con la API del clima'
            ], 500);
        }
    }
}
