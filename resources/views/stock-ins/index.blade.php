@extends('layouts.admin')

@section('page-title', 'Stock-In')

@section('content')
    ...

<div class="d-flex justify-content-between mb-3">

    <h3>Stock In</h3>

    <a href="{{ route('stock-ins.create') }}"
       class="btn btn-primary">

        Tambah Stock In

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">

{{ session('success') }}

</div>

@endif

<table class="table table-bordered">

<thead class="table-dark">

<tr>

<th>No</th>

<th>Tanggal</th>

<th>Produk</th>

<th>Supplier</th>

<th>Qty</th>

<th>Note</th>

<th width="180">Action</th>

</tr>

</thead>

<tbody>

@foreach($stockIns as $item)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $item->received_date }}</td>

<td>{{ $item->product->product_name }}</td>

<td>{{ $item->supplier->supplier_name }}</td>

<td>{{ $item->quantity }}</td>

<td>{{ $item->notes }}</td>

<td>{{ number_format($item->purchase_price, 0, ',', '.') }}</td>

<td>

<a href="{{ route('stock-ins.edit',$item) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('stock-ins.destroy',$item) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection