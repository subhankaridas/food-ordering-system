@extends('layouts.app')

@section('content')

<h2>Settings</h2>

<form>

<div class="mb-3">
<label>Restaurant Name</label>
<input type="text" class="form-control">
</div>

<div class="mb-3">
<label>Contact Email</label>
<input type="email" class="form-control">
</div>

<button class="btn btn-primary">Save</button>

</form>

@endsection