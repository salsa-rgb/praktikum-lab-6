@extends('layouts.admin')

@section('page-title', 'Products')

@section('content')
    ...

<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Products</h3>

    <a href="{{ route('products.create') }}"
        class="btn btn-primary">

        + Add Product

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
<th>Code</th>
<th>Product</th>
<th>Category</th>
<th>Supplier</th>
<th>Stock Min</th>
<th>Safety</th>
<th>Action</th>

</tr>

</thead>

<tbody>

@forelse($products as $product)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $product->product_code }}</td>

<td>{{ $product->product_name }}</td>

<td>{{ $product->category->category_name }}</td>

<td>{{ $product->supplier->supplier_name }}</td>

<td>{{ $product->minimum_stock }}</td>

<td>{{ $product->safety_stock }}</td>

<td>

<a href="{{ route('products.edit',$product) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('products.destroy',$product) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Delete this product?')"
class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="8" class="text-center">

No data available.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection