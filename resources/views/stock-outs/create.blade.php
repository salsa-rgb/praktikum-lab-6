@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Add Stock Out</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('stock-outs.store') }}" method="POST">

            @csrf

            @include('stock-outs.form')

            <button class="btn btn-primary">
                Save
            </button>

            <a href="{{ route('stock-outs.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection