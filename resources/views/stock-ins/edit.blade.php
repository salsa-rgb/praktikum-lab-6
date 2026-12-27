@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Edit Stock In</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('stock-ins.update', $stockIn) }}" method="POST">

            @csrf
            @method('PUT')

            @include('stock-ins.form')

            <button class="btn btn-primary">
                Update
            </button>

            <a href="{{ route('stock-ins.index') }}"
               class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection