<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockOut;
use Illuminate\Http\Request;

class StockOutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
{
    $stockOuts = StockOut::with('product')
                    ->latest()
                    ->get();

    return view('stock-outs.index', compact('stockOuts'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $products = Product::orderBy('product_name')->get();

    return view('stock-outs.create', compact('products'));
}
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'issued_date' => 'required|date',
            'notes' => 'nullable',
        ]);

        StockOut::create([
            'product_id'  => $request->product_id,
            'user_id'     => auth()->id(),
            'quantity'    => $request->quantity,
            'destination' => $request->destination,
            'issued_date' => $request->issued_date,
            'notes'       => $request->notes,
        ]);

        $product = Product::findOrFail($request->product_id);
        $product->decrement('current_stock', $request->quantity);

        return redirect()->route('stock-outs.index')
            ->with('success', 'Stock Out berhasil ditambahkan.');   
    }

    /**
     * Display the specified resource.
     */
    public function show(StockOut $stockOut)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StockOut $stockOut)
{
    $products = Product::orderBy('product_name')->get();

    return view('stock-outs.edit', compact(
        'stockOut',
        'products'
    ));
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, StockOut $stockOut)
{
    $request->validate([
        'product_id'   => 'required',
        'quantity'     => 'required|integer|min:1',
        'destination'  => 'required',
        'issued_date'  => 'required|date',
        'notes'        => 'nullable',
    ]);

    // Kembalikan stok lama
    $oldProduct = Product::findOrFail($stockOut->product_id);
    $oldProduct->increment('current_stock', $stockOut->quantity);

    // Update data Stock Out
    $stockOut->update([
        'product_id'   => $request->product_id,
        'quantity'     => $request->quantity,
        'destination'  => $request->destination,
        'issued_date'  => $request->issued_date,
        'notes'        => $request->notes,
    ]);

    // Kurangi stok sesuai data baru
    $newProduct = Product::findOrFail($request->product_id);
    $newProduct->decrement('current_stock', $request->quantity);

    return redirect()
        ->route('stock-outs.index')
        ->with('success', 'Stock Out berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(StockOut $stockOut)
{
    $product = $stockOut->product;

    // Kembalikan stok
    $product->increment('current_stock', $stockOut->quantity);

    // Hapus data
    $stockOut->delete();

    return redirect()
        ->route('stock-outs.index')
        ->with('success', 'Stock Out berhasil dihapus.');
}
}
