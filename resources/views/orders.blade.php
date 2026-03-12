@extends('layouts.app')

@section('content')

<h2>Orders</h2>

<table border="1" cellpadding="10">

<tr>
<th>Order ID</th>
<th>Total</th>
<th>Status</th>
</tr>

@foreach($orders as $order)

<tr>

<td>{{ $order->id }}</td>

<td>{{ $order->total_price }}</td>

<td>{{ $order->status }}</td>

</tr>

@endforeach

</table>

@endsection