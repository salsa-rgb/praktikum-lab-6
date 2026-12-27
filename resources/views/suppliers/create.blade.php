@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Add Supplier</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('suppliers.store') }}" method="POST">

            @csrf

            @include('suppliers.form')

            <button class="btn btn-primary">
                Save
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection