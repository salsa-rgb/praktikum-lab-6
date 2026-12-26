<?php

namespace App\Http\Controllers;

use App\Models\ReplenishmentLog;
use App\Models\Product;
use Illuminate\Http\Request;

class ReplenishmentLogController extends Controller
{
    public function index()
    {
        $products = Product::with('category', 'supplier')
                        ->orderBy('product_name')
                        ->get()
                        ->map(function ($product) {
                            $rop = ($product->avg_daily_sales * $product->lead_time)
                                    + $product->safety_stock;
                            $product->rop           = round($rop, 2);
                            $product->needs_restock = $product->current_stock <= $rop;
                            $product->reorder_qty   = max(0, $rop - $product->current_stock);
                            return $product;
                        });

        return view('replenishments.index', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
            'notes'      => 'nullable|string|max:255',
        ]);

        ReplenishmentLog::create([
            'product_id'   => $request->product_id,
            'quantity'     => $request->quantity,
            'notes'        => $request->notes,
            'reorder_date' => now(),
            'status'       => 'pending',
        ]);

        return redirect()
            ->route('replenishments.index')
            ->with('success', 'Replenishment order berhasil dibuat.');
    }

    public function update(Request $request, ReplenishmentLog $replenishmentLog)
    {
        $request->validate([
            'status' => 'required|in:pending,ordered,received,cancelled',
        ]);

        $replenishmentLog->update(['status' => $request->status]);

        return redirect()
            ->route('replenishments.index')
            ->with('success', 'Status replenishment berhasil diperbarui.');
    }

    public function destroy(ReplenishmentLog $replenishmentLog)
    {
        $replenishmentLog->delete();

        return redirect()
            ->route('replenishments.index')
            ->with('success', 'Replenishment log berhasil dihapus.');
    }
}