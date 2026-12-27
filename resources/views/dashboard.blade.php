@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')

@php
    $stats = [
        [
            'label' => 'Total Products',
            'value' => $totalProducts,
            'icon' => 'bi-box',
            'color' => '#3b6ef6',
            'trend' => $productsTrend,
            'trendLabel' => 'this month',
        ],
        [
            'label' => 'Total Categories',
            'value' => $totalCategories,
            'icon' => 'bi-tags',
            'color' => '#8b5cf6',
            'trend' => null,
            'trendLabel' => null,
        ],
        [
            'label' => 'Total Suppliers',
            'value' => $totalSuppliers,
            'icon' => 'bi-truck',
            'color' => '#0ea5e9',
            'trend' => null,
            'trendLabel' => null,
        ],
        [
            'label' => 'Total Stock In',
            'value' => $totalStockIn,
            'icon' => 'bi-box-arrow-in-down',
            'color' => '#22c55e',
            'trend' => $stockInTrend,
            'trendLabel' => 'from last week',
        ],
        [
            'label' => 'Total Stock Out',
            'value' => $totalStockOut,
            'icon' => 'bi-box-arrow-up',
            'color' => '#f97316',
            'trend' => $stockOutTrend,
            'trendLabel' => 'from last week',
        ],
        [
            'label' => 'Need Restock',
            'value' => $needRestock,
            'icon' => 'bi-exclamation-triangle',
            'color' => '#ef4444',
            'trend' => null,
            'trendLabel' => null,
        ],
    ];
@endphp

<div class="row g-3">
    @foreach ($stats as $stat)
        <div class="col-md-6 col-xl-4">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-body">

                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <div class="d-flex align-items-center justify-content-center rounded-3"
                             style="width:48px; height:48px; background:{{ $stat['color'] }}1A;">
                            <i class="bi {{ $stat['icon'] }} fs-4" style="color: {{ $stat['color'] }};"></i>
                        </div>

                        @if (!is_null($stat['trend']))
                            @php $isUp = $stat['trend'] >= 0; @endphp
                            <span class="small fw-semibold {{ $isUp ? 'text-success' : 'text-danger' }}">
                                <i class="bi {{ $isUp ? 'bi-graph-up-arrow' : 'bi-graph-down-arrow' }}"></i>
                                {{ $isUp ? '+' : '' }}{{ $stat['trend'] }}% {{ $stat['trendLabel'] }}
                            </span>
                        @endif
                    </div>

                    <div class="fs-3 fw-bold">{{ $stat['value'] }}</div>
                    <div class="text-muted small">{{ $stat['label'] }}</div>

                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="card border-0 rounded-4 shadow-sm mt-4">
    <div class="card-body p-4">
        <h3 class="mb-2">Welcome 👋</h3>
        <p class="mb-0 text-muted">
            Selamat datang di <b>Smart Inventory Replenishment System.</b>
            Gunakan menu di sebelah kiri untuk mengelola data produk, stok masuk, stok
            keluar, supplier, kategori, dan melihat rekomendasi restock.
        </p>
    </div>
</div>

@endsection