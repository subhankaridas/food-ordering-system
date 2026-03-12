@extends('layouts.app')

@section('content')

<h2>Add Food Item</h2>

<form action="/foods" method="POST" enctype="multipart/form-data">

@csrf

<div class="mb-3">
<label>Food Name</label>
<input type="text" name="name" class="form-control">
</div>

<div class="mb-3">
<label>Description</label>
<textarea name="description" class="form-control"></textarea>
</div>

<div class="mb-3">
<label>Price</label>
<input type="number" name="price" class="form-control">
</div>

<div class="mb-3">
<label>Image</label>
<input type="file" name="image" class="form-control">
</div>

<button class="btn btn-success">Add Food</button>

</form>

@endsection