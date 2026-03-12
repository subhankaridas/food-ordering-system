@extends('layouts.app')

@section('content')

<h2>Food Menu (Admin)</h2>

<a href="/foods/create" class="btn btn-primary">Add Food</a>

<table class="table">

<tr>
<th>ID</th>
<th>Name</th>
<th>Price</th>
<th>Image</th>
</tr>

@foreach($foods as $food)

<tr>
<td>{{$food->id}}</td>
<td>{{$food->name}}</td>
<td>{{$food->price}}</td>

<td>
<img src="/food_images/{{$food->image}}" width="80">
</td>

</tr>

@endforeach

</table>

@endsection