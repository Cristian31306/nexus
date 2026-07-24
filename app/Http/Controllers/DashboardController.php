<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMarket = DB::table('market_purchases')->sum('total_amount');
        
        $totalExpenses = DB::table('finances')->where('type', 'expense')->whereMonth('created_at', now()->month)->sum('amount');
        $totalIncomes = DB::table('finances')->where('type', 'income')->whereMonth('created_at', now()->month)->sum('amount');
        
        $vehicle = DB::table('vehicle_logs')->orderBy('created_at', 'desc')->first();
        $recentNotes = DB::table('notes')->orderBy('created_at', 'desc')->take(4)->get();

        return Inertia::render('Dashboard', [
            'stats' => [
                'market_month' => $totalMarket,
                'expenses_month' => $totalExpenses,
                'incomes_month' => $totalIncomes,
                'current_km' => $vehicle ? $vehicle->current_km : 0,
            ],
            'notes' => $recentNotes,
        ]);
    }

    public function market()
    {
        $products = DB::table('products')->orderBy('name')->get();
        $purchases = DB::table('market_purchases')
            ->orderBy('purchase_date', 'desc')
            ->take(10)
            ->get();
            
        return Inertia::render('Market/Index', [
            'products' => $products,
            'recent_purchases' => $purchases
        ]);
    }

    public function vehicle()
    {
        $logs = DB::table('vehicle_logs')->orderBy('created_at', 'desc')->get();
        $maintenances = DB::table('vehicle_maintenances')->orderBy('next_due_km', 'asc')->get();
        
        $metrics = [
            'last_route_km' => 0,
            'cost_per_km' => 0,
            'rendimiento' => 0,
            'next_maintenance' => null
        ];

        if ($logs->count() >= 2) {
            $lastLog = $logs[0];
            $prevLog = $logs[1];
            
            $routeKm = max(0, $lastLog->current_km - $prevLog->current_km);
            $metrics['last_route_km'] = $routeKm;
            
            if ($routeKm > 0) {
                $metrics['cost_per_km'] = $lastLog->fuel_cost / $routeKm;
            }
            
            if ($lastLog->gallons > 0 && $routeKm > 0) {
                $metrics['rendimiento'] = $routeKm / $lastLog->gallons;
            }
        }

        $currentKm = $logs->count() > 0 ? $logs[0]->current_km : 0;
        $nextMaint = $maintenances->where('next_due_km', '>', $currentKm)->first();
        if ($nextMaint) {
            $metrics['next_maintenance'] = $nextMaint;
        }

        return Inertia::render('Vehicle/Index', [
            'logs' => $logs,
            'maintenances' => $maintenances,
            'metrics' => $metrics
        ]);
    }

    public function finances()
    {
        $finances = DB::table('finances')->orderBy('created_at', 'desc')->get();
        $notes = DB::table('notes')->orderBy('created_at', 'desc')->get();
        
        return Inertia::render('Finances/Index', [
            'finances' => $finances,
            'notes' => $notes
        ]);
    }

    public function storeMarket(Request $request)
    {
        $validated = $request->validate([
            'store_name' => 'required|string',
            'total_amount' => 'required|numeric'
        ]);

        DB::table('market_purchases')->insert([
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'store_name' => $validated['store_name'],
            'total_amount' => $validated['total_amount'],
            'purchase_date' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }

    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'current_km' => 'required|integer',
            'fuel_cost' => 'required|numeric',
            'gallons' => 'nullable|numeric',
            'notes' => 'nullable|string'
        ]);

        DB::table('vehicle_logs')->insert([
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'current_km' => $validated['current_km'],
            'fuel_cost' => $validated['fuel_cost'],
            'gallons' => $validated['gallons'],
            'notes' => $validated['notes'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }

    public function storeFinance(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|in:income,expense',
            'amount' => 'required|numeric',
            'category' => 'required|string',
            'description' => 'nullable|string'
        ]);

        DB::table('finances')->insert([
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'type' => $validated['type'],
            'amount' => $validated['amount'],
            'category' => $validated['category'],
            'description' => $validated['description'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }

    public function storeNote(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
            'category' => 'nullable|string'
        ]);

        DB::table('notes')->insert([
            'id' => \Illuminate\Support\Str::uuid()->toString(),
            'title' => $validated['title'],
            'content' => $validated['content'],
            'category' => $validated['category'] ?? 'Manual',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back();
    }
}
