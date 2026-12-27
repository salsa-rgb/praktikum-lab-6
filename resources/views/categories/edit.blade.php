@extends('layouts.admin')

@section('title','Edit Category')

@section('content')

<div class="container">

<div class="card">

<div class="card-header">

Edit Category

</div>

<div class="card-body">

<form action="{{ route('categories.update',$category->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="mb-3">

<label>Category Name</label>

<input
type="text"
name="category_name"
class="form-control"
value="{{ $category->category_name }}">

</div>

<div class="mb-3">

<label>Description</label>

<textarea
name="description"
class="form-control">{{ $category->description }}</textarea>

</div>

<button class="btn btn-success">

Update

</button>

<a href="{{ route('categories.index') }}"
class="btn btn-secondary">

Kembali

</a>

</form>

</div>

</div>

</div>

@endsection