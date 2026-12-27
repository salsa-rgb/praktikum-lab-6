<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\StockIn;
use App\Models\StockOut;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCategories = Category::count();
        $totalSuppliers = Supplier::count();

        $totalStockIn = StockIn::sum('quantity');
        $totalStockOut = StockOut::sum('quantity');

        $needRestock = Product::get()->filter(function ($product) {
            $rop = ($product->avg_daily_sales * $product->lead_time)
                    + $product->safety_stock;
            return $product->current_stock <= $rop;
        })->count();

        $productsThisMonth = Product::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        $productsBeforeThisMonth = $totalProducts - $productsThisMonth;
        $productsTrend = $productsBeforeThisMonth > 0
            ? round(($productsThisMonth / $productsBeforeThisMonth) * 100, 1)
            : null;

        $stockInThisWeek = StockIn::whereBetween('received_date', [
            now()->startOfWeek(), now()->endOfWeek(),
        ])->sum('quantity');
        $stockInLastWeek = StockIn::whereBetween('received_date', [
            now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek(),
        ])->sum('quantity');
        $stockInTrend = $stockInLastWeek > 0
            ? round((($stockInThisWeek - $stockInLastWeek) / $stockInLastWeek) * 100, 1)
            : null;

        $stockOutThisWeek = StockOut::whereBetween('issued_date', [
            now()->startOfWeek(), now()->endOfWeek(),
        ])->sum('quantity');
        $stockOutLastWeek = StockOut::whereBetween('issued_date', [
            now()->subWeek()->startOfWeek(), now()->subWeek()->endOfWeek(),
        ])->sum('quantity');
        $stockOutTrend = $stockOutLastWeek > 0
            ? round((($stockOutThisWeek - $stockOutLastWeek) / $stockOutLastWeek) * 100, 1)
            : null;

        $lowStockProducts = Product::get()->filter(function ($product) {
            $rop = ($product->avg_daily_sales * $product->lead_time)
                    + $product->safety_stock;
            return $product->current_stock <= $rop;
        })->take(5);

        $recentStockIn = StockIn::with('product')
            ->latest('received_date')
            ->take(5)
            ->get();

        $recentStockOut = StockOut::with('product')
            ->latest('issued_date')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCategories',
            'totalSuppliers',
            'totalStockIn',
            'totalStockOut',
            'needRestock',
            'productsTrend',
            'stockInTrend',
            'stockOutTrend',
            'lowStockProducts',
            'recentStockIn',
            'recentStockOut'
        ));
    }
}