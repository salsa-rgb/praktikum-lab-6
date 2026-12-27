@extends('layouts.admin')

@section('content')

<div class="card shadow">

    <div class="card-header">
        <h4>Edit Supplier</h4>
    </div>

    <div class="card-body">

        <form action="{{ route('suppliers.update',$supplier) }}" method="POST">

            @csrf
            @method('PUT')

            @include('suppliers.form')

            <button class="btn btn-success">
                Update
            </button>

            <a href="{{ route('suppliers.index') }}" class="btn btn-secondary">
                Cancel
            </a>

        </form>

    </div>

</div>

@endsection