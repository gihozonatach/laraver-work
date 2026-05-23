<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockIn;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class stockinController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_id' => 'required|integer|exists:stocks,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        DB::transaction(function () use ($validated) {
            $stock = Stock::findOrFail($validated['stock_id']);
            $stock->quantity += $validated['quantity'];
            $stock->save();

            StockIn::create($validated);
        });

        return response()->json(['message' => 'Stock in saved']);
    }
}
