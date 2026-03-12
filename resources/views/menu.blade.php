@extends('layouts.app')

@section('content')

<h2 class="mb-4 text-white">Restaurant Menu</h2>

<div class="row">

@foreach($foods as $food)

<div class="col-md-4 mb-4">

<div class="card food-card">

<img src="{{ asset('food_images/'.$food->image) }}" class="card-img-top food-img">

<div class="card-body">

<h5>{{ $food->name }}</h5>

<p>{{ $food->description }}</p>

<p class="price">₹{{ $food->price }}</p>

<a href="/add-to-cart/{{ $food->id }}" class="btn btn-danger">
Add to Cart
</a>

</div>

</div>

</div>

@endforeach

</div>

@endsection