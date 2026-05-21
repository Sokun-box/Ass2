@extends('layouts.master')

@section('content')

<h2>Book List</h2>

@foreach($products as $product)

<div class="card">

    <img src="{{ $product['image'] }}" class="book-image">

    <h3>{{ $product['title'] }}</h3>

    <p>Author: {{ $product['author'] }}</p>

    <p>Price: ${{ $product['price'] }}</p>

</div>

@endforeach

@endsection