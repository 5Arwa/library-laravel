@extends('layout')

@section('title')
Create Category
@endsection

@section('content')
    @include("errors")

    <h1>Create Category</h1>
    <form action="{{url('categories')}}" method="post" enctype="multipart/form-data">
    @csrf
     <input type="text" name="title" value="{{old('title')}}" id="">
     {{-- @error('title')
         {{$message}}
     @enderror --}}
     <textarea name="desc" id="" cols="30" rows="10">{{old('desc')}}</textarea>
      {{-- @error('desc')
         {{$message}}
     @enderror --}}
<input type="file" name="image" id="">
     <button type="submit">add</button>



    </form>
    @endsection
