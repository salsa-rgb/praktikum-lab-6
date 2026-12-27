<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Supplier;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
{
    $products = Product::with(['category', 'supplier'])
        ->orderBy('product_name')
        ->get();

    return view('products.index', compact('products'));
}

    public function create()
    {
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('products.create', compact(
            'categories',
            'suppliers'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_id'=>'required',
            'supplier_id'=>'required',
            'product_code'=>'required|unique:products',
            'product_name'=>'required',
            'unit'=>'required',
            'minimum_stock'=>'required|integer',
            'safety_stock'=>'required|integer',
            'lead_time'=>'required|integer',
            'avg_daily_sales'=>'required|numeric',
            'selling_price'=>'required|numeric',
            'purchase_price'=>'required|numeric',
        ]);

        Product::create($request->all());

        return redirect()
            ->route('products.index')
            ->with('success','Product berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        return view('products.show',compact('product'));
    }

    public function edit(Product $product)
    {
        $categories=Category::all();
        $suppliers=Supplier::all();

        return view(
            'products.edit',
            compact(
                'product',
                'categories',
                'suppliers'
            )
        );
    }

    public function update(Request $request, Product $product)
    {
        $request->validate([
            'category_id'=>'required',
            'supplier_id'=>'required',
            'product_code'=>'required|unique:products,product_code,'.$product->id,
            'product_name'=>'required',
            'unit'=>'required',
            'minimum_stock'=>'required|integer',
            'safety_stock'=>'required|integer',
            'lead_time'=>'required|integer',
            'avg_daily_sales'=>'required|numeric',
            'selling_price'=>'required|numeric',
            'purchase_price'=>'required|numeric',
        ]);

        $product->update($request->all());

        return redirect()
            ->route('products.index')
            ->with('success','Product berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('success','Product berhasil dihapus.');
    }
}