@extends('layouts.admin')

@section('page-title', 'Replenishment')

@section('content')
    ...

<div class="d-flex justify-content-between align-items-center mb-4">

    <h3>Replenishment Recommendation</h3>

</div>

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Product</th>

<th>Current Stock</th>

<th>Minimum</th>

<th>Safety</th>

<th>Lead Time</th>

<th>Avg Sales</th>

<th>ROP</th>

<th>Status</th>

</tr>

</thead>

<tbody>

@foreach($products as $product)

@php

$rop = ($product->avg_daily_sales * $product->lead_time)
        + $product->safety_stock;

@endphp

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $product->product_name }}</td>

<td>{{ $product->current_stock }}</td>

<td>{{ $product->minimum_stock }}</td>

<td>{{ $product->safety_stock }}</td>

<td>{{ $product->lead_time }}</td>

<td>{{ $product->avg_daily_sales }}</td>

<td>{{ number_format($rop,2) }}</td>

<td>

@if($product->current_stock <= $rop)

<span class="badge bg-danger">

Need Restock

</span>

@else

<span class="badge bg-success">

Safe

</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</div>

@endsection