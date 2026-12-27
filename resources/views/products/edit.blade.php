@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Edit Product</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('products.update',$product) }}" method="POST">

            @csrf
            @method('PUT')

            @include('products.form')

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('products.index') }}"
                class="btn btn-secondary">

                Cancel

            </a>

        </form>

    </div>

</div>

@endsection