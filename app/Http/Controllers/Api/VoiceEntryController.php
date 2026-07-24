<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GeminiVoiceService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class VoiceEntryController extends Controller
{
    protected $voiceService;

    public function __construct(GeminiVoiceService $voiceService)
    {
        $this->voiceService = $voiceService;
    }

    public function store(Request $request)
    {
        $request->validate([
            'transcript' => 'required|string',
        ]);

        try {
            $parsedData = $this->voiceService->parseTranscript($request->input('transcript'));

            if (! isset($parsedData['intent'])) {
                return response()->json(['error' => 'No intent found'], 400);
            }

            $message = 'Guardado exitosamente.';

            switch ($parsedData['intent']) {
                case 'finance':
                    DB::table('finances')->insert([
                        'id' => Str::uuid(),
                        'type' => $parsedData['type'] ?? 'expense',
                        'amount' => $parsedData['amount'] ?? 0,
                        'category' => $parsedData['category'] ?? 'general',
                        'description' => $parsedData['description'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Guardado: Finanzas '.($parsedData['type'] ?? '').' $'.number_format($parsedData['amount'] ?? 0);
                    break;

                case 'vehicle_fuel':
                    DB::table('vehicle_logs')->insert([
                        'id' => Str::uuid(),
                        'current_km' => $parsedData['current_km'] ?? 0,
                        'fuel_cost' => $parsedData['fuel_cost'] ?? 0,
                        'fuel_gallons' => $parsedData['fuel_gallons'] ?? 0,
                        'notes' => $parsedData['notes'] ?? null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = 'Guardado: Moto '.number_format($parsedData['current_km'] ?? 0).'km, $'.number_format($parsedData['fuel_cost'] ?? 0);
                    break;

                case 'market_item':
                    $productName = $parsedData['product_name'] ?? 'Desconocido';
                    $product = DB::table('products')->where('name', $productName)->first();

                    if (! $product) {
                        $productId = Str::uuid();
                        DB::table('products')->insert([
                            'id' => $productId,
                            'name' => $productName,
                            'category' => 'general',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $productId = $product->id;
                    }

                    $today = now()->format('Y-m-d');
                    $purchase = DB::table('market_purchases')->where('purchase_date', $today)->first();

                    if (! $purchase) {
                        $purchaseId = Str::uuid();
                        DB::table('market_purchases')->insert([
                            'id' => $purchaseId,
                            'store_name' => $parsedData['store_name'] ?? 'Supermercado',
                            'total_amount' => 0,
                            'purchase_date' => $today,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    } else {
                        $purchaseId = $purchase->id;
                    }

                    DB::table('market_items')->insert([
                        'id' => Str::uuid(),
                        'purchase_id' => $purchaseId,
                        'product_id' => $productId,
                        'quantity' => $parsedData['quantity'] ?? 1,
                        'unit_price' => $parsedData['price'] ?? 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    $total = ($parsedData['price'] ?? 0) * ($parsedData['quantity'] ?? 1);
                    DB::table('market_purchases')->where('id', $purchaseId)->increment('total_amount', $total);

                    $message = 'Guardado: Mercado '.$productName.' $'.number_format($parsedData['price'] ?? 0);
                    break;

                case 'note':
                    DB::table('notes')->insert([
                        'id' => Str::uuid(),
                        'title' => $parsedData['title'] ?? 'Nota sin título',
                        'content' => $parsedData['content'] ?? '',
                        'category' => $parsedData['category'] ?? 'general',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                    $message = "Guardado: Nota '".($parsedData['title'] ?? '')."'";
                    break;

                default:
                    return response()->json(['error' => 'Intent desconocido'], 400);
            }

            return response()->json([
                'message' => $message,
                'data' => $parsedData,
            ], 200);

        } catch (Exception $e) {
            return response()->json([
                'error' => 'Hubo un error procesando el audio',
                'details' => $e->getMessage(),
            ], 500);
        }
    }
}
