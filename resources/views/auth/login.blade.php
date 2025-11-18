@extends('layout')

@section('content')

@include('errors')
<div class="container">
<form action="{{url('login')}}" method="post">
@csrf
<input type="email" class='form-controlr w-50' name="email"  id="">
<input type="text"  class='form-controlr w-50' name="password" id="">
<button type="submit">login</button>

</form>
</div>

@endsection