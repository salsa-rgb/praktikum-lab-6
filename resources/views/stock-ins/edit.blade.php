@extends('layouts.admin')

@section('content')

<h3>Edit Stock In</h3>

<form
action="{{ route('stock-ins.update',$stockIn) }}"
method="POST">

@csrf
@method('PUT')

@include('stock-ins.form')

</form>

@endsection