@extends('Layouts.master')

@section('pagetitle')
Laravel Comics
@endsection

@php
$comics = config('comics')
@endphp

@section('content')

<div class="container comics-container">
    @foreach($comics as $index => $comic)
    <x-card :thumb="$comic['thumb']" :title="$comic['title']" :index="$index"/>
    @endforeach
</div>
<div class="cta-btn d-flex justify-content-center align-items-center mt-4 mb-3">
    <button class="text-white">Load More</button>
</div>
@endsection