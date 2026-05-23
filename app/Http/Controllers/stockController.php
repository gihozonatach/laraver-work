<?php

namespace App\Http\Controllers;

use App\Models\Stock;
use Illuminate\Http\Request;

class stockController extends Controller
{
    public function index()
    {
        return Stock::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:0',
            'price' => 'required|numeric|min:0',
        ]);

        $stock = Stock::create($validated);

        return response()->json([
            'message' => 'stock saved',
            'data' => $stock,
        ]);
    }

    public function update(Request $request, $id)
    {
        $stock = Stock::find($id);

        if (! $stock) {
            return response()->json(['message' => 'stock not found'], 404);
        }

        $validated = $request->validate([
            'product_name' => 'sometimes|string|max:255',
            'quantity' => 'sometimes|integer|min:0',
            'price' => 'sometimes|numeric|min:0',
        ]);

        $stock->update($validated);

        return response()->json([
            'message' => 'stock updated',
            'data' => $stock,
        ]);
    }

    public function destroy($id)
    {
        $stock = Stock::find($id);

        if (! $stock) {
            return response()->json(['message' => 'stock not found'], 404);
        }

        $stock->delete();

        return response()->json(['message' => 'stock deleted']);
    }
}
