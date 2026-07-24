<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportMarketListCommand extends Command
{
    protected $signature = 'import:market';
    protected $description = 'Import market list from excel';

    public function handle()
    {
        $filePath = storage_path('app/listado_mercado.xlsx');
        
        if (!file_exists($filePath)) {
            $this->error('File listado_mercado.xlsx not found in storage/app');
            return;
        }

        $this->info('Reading excel file...');
        $spreadsheet = IOFactory::load($filePath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Remove header row
        array_shift($rows);

        $this->info('Importing data...');
        
        $productsMap = []; // name => uuid
        $purchasesMap = []; // short_id => uuid

        DB::beginTransaction();
        try {
            foreach ($rows as $row) {
                // Ensure row has data
                if (empty(array_filter($row))) {
                    continue;
                }

                $productId = $row[0] ?? null;
                $marketId = $row[1] ?? null;
                $productName = $row[2] ?? 'Desconocido';
                $unitPrice = $row[3] ?? 0;
                $quantity = $row[4] ?? 1;

                if (!$productId || !$marketId) continue;

                // Process Product
                if (!isset($productsMap[$productName])) {
                    $existingProduct = DB::table('products')->where('name', $productName)->first();
                    
                    if ($existingProduct) {
                        $productUuid = $existingProduct->id;
                    } else {
                        $productUuid = Str::uuid()->toString();
                        DB::table('products')->insert([
                            'id' => $productUuid,
                            'name' => $productName,
                            'category' => 'general',
                            'unit_measure' => 'unit',
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }
                    $productsMap[$productName] = $productUuid;
                } else {
                    $productUuid = $productsMap[$productName];
                }

                // Process Purchase
                if (!isset($purchasesMap[$marketId])) {
                    $purchaseUuid = Str::uuid()->toString();
                    $purchasesMap[$marketId] = $purchaseUuid;

                    DB::table('market_purchases')->insert([
                        'id' => $purchaseUuid,
                        'store_name' => 'Importación Histórica',
                        'total_amount' => 0,
                        'purchase_date' => now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                } else {
                    $purchaseUuid = $purchasesMap[$marketId];
                }

                // Process Item
                $totalPrice = $unitPrice * $quantity;
                
                DB::table('market_items')->insert([
                    'id' => Str::uuid()->toString(),
                    'purchase_id' => $purchaseUuid,
                    'product_id' => $productUuid,
                    'quantity' => $quantity,
                    'unit_price' => $unitPrice,
                    'previous_price' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Update total amount of the purchase
                DB::table('market_purchases')
                    ->where('id', $purchaseUuid)
                    ->increment('total_amount', $totalPrice);
            }
            DB::commit();
            $this->info('Importación completada con éxito.');
        } catch (\Exception $e) {
            DB::rollBack();
            $this->error('Error importing data: ' . $e->getMessage());
        }
    }
}
