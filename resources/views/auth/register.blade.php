@extends('layout')

@section('content')
<div class="container">
<form action="{{url('register')}}" method="post">
@csrf
<input type="text" class='form-controlr w-50' name="name"  id="">
<input type="email" class='form-controlr w-50' name="email"  id="">
<input type="text"  class='form-controlr w-50' name="password" id="">
<input type="text" class='form-controlr w-50' name="password_confirmation"  id="">
<button type="submit">register</button>

</form>
</div>

@endsection