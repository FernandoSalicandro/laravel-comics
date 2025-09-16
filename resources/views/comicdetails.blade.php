@extends('Layouts.master')

@section('pagetitle')
Comic details
@endsection


@php
$comics = config('comics')
@endphp

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <img src="{{ $comic['thumb'] }}" alt="{{ $comic['title'] }}" class="img-fluid" >
        </div>
        <div class="col-md-8 text-white">
            <h1>{{ $comic['title'] }}</h1>
            <p>{{ $comic['description'] }}</p>
            <p>Price: {{ $comic['price'] }}</p>
            <p>Series: {{ $comic['series'] }}</p>
            <p>Sale Date: {{ $comic['sale_date'] }}</p>
            <p>Type: {{ $comic['type'] }}</p>
        </div>
    </div>
</div>
@endsection