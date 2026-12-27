@extends('layouts.admin')

@section('content')

<h3>Tambah Stock In</h3>

<form action="{{ route('stock-ins.store') }}"
method="POST">

@csrf

@include('stock-ins.form')

</form>

@endsection