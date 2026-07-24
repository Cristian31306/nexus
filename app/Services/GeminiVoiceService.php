<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Http;

class GeminiVoiceService
{
    public function parseTranscript(string $transcript): array
    {
        $apiKey = config('services.gemini.key');
        $endpoint = "https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}";

        $systemInstruction = "Eres el parser central de mi PWA. Tu tarea es analizar el texto extraído por voz y mapearlo estrictamente a una de las siguientes intenciones (intents) devolviendo JSON válido.

        OPCIONES DE INTENT:
        1. 'finance': Para gastos/ingresos generales.
           JSON: {\"intent\": \"finance\", \"type\": \"expense\"|\"income\", \"amount\": number, \"category\": string, \"description\": string}

        2. 'vehicle_fuel': Para tanqueos o kilometraje de la moto.
           JSON: {\"intent\": \"vehicle_fuel\", \"current_km\": number, \"fuel_cost\": number, \"fuel_gallons\": number, \"notes\": string}

        3. 'market_item': Para productos o compras de mercado.
           JSON: {\"intent\": \"market_item\", \"product_name\": string, \"price\": number, \"quantity\": number, \"store_name\": string}

        4. 'note': Para recordatorios, tareas o ideas de software.
           JSON: {\"intent\": \"note\", \"title\": string, \"content\": string, \"category\": string}";

        $response = Http::withHeaders(['Content-Type' => 'application/json'])
            ->post($endpoint, [
                'contents' => [
                    ['parts' => [['text' => $systemInstruction."\n\nTexto dictado: \"{$transcript}\""]]],
                ],
                'generationConfig' => [
                    'response_mime_type' => 'application/json',
                ],
            ]);

        if ($response->failed()) {
            throw new Exception('Error comunicando con Gemini API');
        }

        return json_decode($response->json('candidates.0.content.parts.0.text'), true);
    }
}
