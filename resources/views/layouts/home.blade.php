<!DOCTYPE html>
<html>

<head>

<title>Food Ordering</title>

</head>

<body>

<h1>Food Menu</h1>

@foreach($foods as $food)

<div>

<h3>{{ $food->name }}</h3>

<p>{{ $food->description }}</p>

<p>Price: {{ $food->price }}</p>

<a href="/add-to-cart/{{ $food->id }}">Add to Cart</a>

</div>

@endforeach

</body>

</html>