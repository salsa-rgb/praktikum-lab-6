@extends('layouts.admin')

@section('content')

<h2 class="mb-4">
    Dashboard
</h2>

<div class="row">

    <div class="col-md-3">

        <div class="card shadow">

            <div class="card-body">

                <h6>Total Product</h6>

                <h2>{{ $totalProduct }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow">

            <div class="card-body">

                <h6>Total Category</h6>

                <h2>{{ $totalCategory }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow">

            <div class="card-body">

                <h6>Total Supplier</h6>

                <h2>{{ $totalSupplier }}</h2>

            </div>

        </div>

    </div>

    <div class="col-md-3">

        <div class="card shadow">

            <div class="card-body">

                <h6>Low Stock</h6>

                <h2>{{ $lowStock }}</h2>

            </div>

        </div>

    </div>

</div>

@endsection