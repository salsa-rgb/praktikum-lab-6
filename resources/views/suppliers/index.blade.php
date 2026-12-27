@extends('layouts.admin')

@section('page-title', 'Suppliers')

@section('content')
    ...
<div class="d-flex justify-content-between align-items-center mb-3">

    <h3>Suppliers</h3>

    <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
        + Add Supplier
    </a>

</div>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<div class="card shadow">

<div class="card-body">

<table class="table table-bordered table-hover">

<thead class="table-dark">

<tr>

<th>No</th>
<th>Supplier</th>
<th>Phone</th>
<th>Email</th>
<th>Address</th>
<th width="170">Action</th>

</tr>

</thead>

<tbody>

@forelse($suppliers as $supplier)

<tr>

<td>{{ $loop->iteration }}</td>

<td>{{ $supplier->supplier_name }}</td>

<td>{{ $supplier->phone }}</td>

<td>{{ $supplier->email }}</td>

<td>{{ $supplier->address }}</td>

<td>

<a href="{{ route('suppliers.edit',$supplier) }}"
class="btn btn-warning btn-sm">

Edit

</a>

<form action="{{ route('suppliers.destroy',$supplier) }}"
method="POST"
class="d-inline">

@csrf
@method('DELETE')

<button
onclick="return confirm('Hapus supplier ini?')"
class="btn btn-danger btn-sm">

Delete

</button>

</form>

</td>

</tr>

@empty

<tr>

<td colspan="6" class="text-center">

Belum ada data supplier.

</td>

</tr>

@endforelse

</tbody>

</table>

</div>

</div>

@endsection