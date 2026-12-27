<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\StockOut;
use Illuminate\Http\Request;

class StockReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate   = $request->input('end_date', now()->toDateString());

        $stockIns = StockIn::with('product')
            ->whereBetween('received_date', [$startDate, $endDate])
            ->latest('received_date')
            ->get();

        $stockOuts = StockOut::with('product')
            ->whereBetween('issued_date', [$startDate, $endDate])
            ->latest('issued_date')
            ->get();

        $totalIn  = $stockIns->sum('quantity');
        $totalOut = $stockOuts->sum('quantity');

        $productSummary = Product::with('category')
            ->get()
            ->map(function ($product) use ($startDate, $endDate) {
                $in  = StockIn::where('product_id', $product->id)
                              ->whereBetween('received_date', [$startDate, $endDate])
                              ->sum('quantity');
                $out = StockOut::where('product_id', $product->id)
                               ->whereBetween('issued_date', [$startDate, $endDate])
                               ->sum('quantity');
                return [
                    'product'       => $product,
                    'stock_in'      => $in,
                    'stock_out'     => $out,
                    'current_stock' => $product->current_stock,
                ];
            });

        return view('reports.stock', compact(
            'stockIns', 'stockOuts',
            'totalIn', 'totalOut',
            'productSummary',
            'startDate', 'endDate'
        ));
    }
}