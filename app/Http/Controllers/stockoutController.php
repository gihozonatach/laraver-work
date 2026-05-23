<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use App\Models\StockOut;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class stockoutController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'stock_id' => 'required|integer|exists:stocks,id',
            'quantity' => 'required|integer|min:1',
            'date' => 'required|date',
        ]);

        $stock = Stock::findOrFail($validated['stock_id']);

        if ($stock->quantity < $validated['quantity']) {
            return response()->json([
                'message' => 'Not enough stock. Available: '.$stock->quantity,
            ], 422);
        }

        DB::transaction(function () use ($validated, $stock) {
            $stock->quantity -= $validated['quantity'];
            $stock->save();

            StockOut::create($validated);
        });

        return response()->json(['message' => 'Stock out saved']);
    }
}
