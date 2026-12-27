@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Edit Stock Out</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('stock-outs.update', $stockOut) }}" method="POST">

            @csrf
            @method('PUT')

            @include('stock-outs.form')

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('stock-outs.index') }}"
                class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection