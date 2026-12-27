<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockIn;
use App\Models\Supplier;
use Illuminate\Http\Request;

class StockInController extends Controller
{
    public function index()
    {
        $stockIns = StockIn::with('product', 'supplier')->latest()->get();

        return view('stock-ins.index', compact('stockIns'));
    }

    public function create()
    {
        $products = Product::all();
        $suppliers = Supplier::all();

        return view('stock-ins.create', compact('products', 'suppliers'));
    }

    public function store(Request $request)
    {
        $request->validate([
    'product_id'     => 'required',
    'supplier_id'    => 'required',
    'received_date'  => 'required|date',
    'purchase_price' => 'required|numeric',
    'quantity'       => 'required|integer|min:1',
    'notes'          => 'nullable',
]);

        StockIn::create([
    'product_id'     => $request->product_id,
    'supplier_id'    => $request->supplier_id,
    'user_id'        => auth()->id(),
    'quantity'       => $request->quantity,
    'purchase_price' => $request->purchase_price,
    'received_date'  => $request->received_date,
    'notes'          => $request->notes,
]);

        $product = Product::findOrFail($request->product_id);

        $product->increment('current_stock', $request->quantity);

        return redirect()->route('stock-ins.index')
            ->with('success', 'Stock In berhasil ditambahkan.');
    }

public function edit(StockIn $stockIn)
{
    $products = Product::orderBy('product_name')->get();
    $suppliers = Supplier::orderBy('supplier_name')->get();

    return view('stock-ins.edit', compact(
        'stockIn',
        'products',
        'suppliers'
    ));
}

public function update(Request $request, StockIn $stockIn)
{
    $request->validate([
        'product_id'     => 'required',
        'supplier_id'    => 'required',
        'received_date'  => 'required|date',
        'purchase_price' => 'required|numeric',
        'quantity'       => 'required|integer|min:1',
        'notes'          => 'nullable',
    ]);

    // Kembalikan stok lama
    $oldProduct = Product::findOrFail($stockIn->product_id);
    $oldProduct->decrement('current_stock', $stockIn->quantity);

    // Update transaksi
    $stockIn->update([
        'product_id'     => $request->product_id,
        'supplier_id'    => $request->supplier_id,
        'quantity'       => $request->quantity,
        'purchase_price' => $request->purchase_price,
        'received_date'  => $request->received_date,
        'notes'          => $request->notes,
    ]);

    // Tambahkan stok baru
    $newProduct = Product::findOrFail($request->product_id);
    $newProduct->increment('current_stock', $request->quantity);

    return redirect()
        ->route('stock-ins.index')
        ->with('success', 'Stock In berhasil diperbarui.');
}

    public function destroy(StockIn $stockIn)
{
    // Ambil produk terkait
    $product = $stockIn->product;

    // Kurangi stok karena transaksi Stock In dibatalkan
    $product->decrement('current_stock', $stockIn->quantity);

    // Hapus data Stock In
    $stockIn->delete();

    return redirect()
        ->route('stock-ins.index')
        ->with('success', 'Stock In berhasil dihapus.');
}

}