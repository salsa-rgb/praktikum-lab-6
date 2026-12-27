@extends('layouts.admin')

@section('page-title', 'Stock-Out')

@section('content')
    ...
<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Stock Out</h3>

    <a href="{{ route('stock-outs.create') }}"
       class="btn btn-primary">

        + Add Stock Out

    </a>

</div>

@if(session('success'))

<div class="alert alert-success">

    {{ session('success') }}

</div>

@endif

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Product</th>
<th>Quantity</th>
<th>Destination</th>
<th>Date</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@forelse($stockOuts as $stockOut)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $stockOut->product->product_name }}</td>

<td>{{ $stockOut->quantity }}</td>

<td>{{ $stockOut->destination }}</td>

<td>{{ $stockOut->issued_date }}</td>

<td>

<a href="{{ route('stock-outs.edit',$stockOut) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('stock-outs.destroy',$stockOut) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete this data?')"
class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

No data available.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection