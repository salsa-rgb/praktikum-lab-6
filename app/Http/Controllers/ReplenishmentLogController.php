<?php

namespace App\Http\Controllers;

use App\Models\ReplenishmentLog;
use Illuminate\Http\Request;

class ReplenishmentLogController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $products = \App\Models\Product::with('category','supplier')
                    ->orderBy('product_name')
                    ->get();

    return view('replenishments.index', compact('products'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ReplenishmentLog $replenishmentLog)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ReplenishmentLog $replenishmentLog)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ReplenishmentLog $replenishmentLog)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ReplenishmentLog $replenishmentLog)
    {
        //
    }
}
