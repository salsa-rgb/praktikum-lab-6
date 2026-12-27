@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Add Product</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('products.store') }}" method="POST">

            @csrf

            @include('products.form')

            <button class="btn btn-primary">
                Save
            </button>

            <a href="{{ route('products.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection