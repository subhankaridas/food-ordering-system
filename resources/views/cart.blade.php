@extends('layouts.app')

@section('content')

<h2 class="text-white">Your Cart</h2>

<div class="card p-4">

<table class="table">

<tr>
<th>Food</th>
<th>Price</th>
<th>Quantity</th>
<th>Total</th>
<th>Action</th>
</tr>

@php $total = 0; @endphp

@foreach($cart as $id => $item)

@php $total += $item['price'] * $item['quantity']; @endphp

<tr>

<td>{{ $item['name'] }}</td>

<td>₹{{ $item['price'] }}</td>

<td>

<a href="/decrease/{{ $id }}" class="btn btn-sm btn-secondary">-</a>

{{ $item['quantity'] }}

<a href="/increase/{{ $id }}" class="btn btn-sm btn-secondary">+</a>

</td>

<td>₹{{ $item['price'] * $item['quantity'] }}</td>

<td>

<a href="/remove-from-cart/{{ $id }}" class="btn btn-danger btn-sm">
Remove
</a>

</td>

</tr>

@endforeach

</table>

<h4>Total Price : ₹{{ $total }}</h4>

<form action="/checkout" method="POST">

@csrf

<button class="btn btn-success">
Place Order
</button>

</form>

</div>

@endsection