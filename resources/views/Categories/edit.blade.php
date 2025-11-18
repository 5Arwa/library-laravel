@extends('layout')

@section('title')
Edit Category
@endsection

@section('content')
   @include("errors")
    <h1>Edit Category</h1>

    <form action="{{url("categories/{$category->id}")}}" method="post"  enctype="multipart/form-data">
    @csrf
    @method('PUT')
     <input type="text" name="title" value="{{$category->title}}" id="">
     {{-- @error('title')
         {{$message}}
     @enderror --}}
     <textarea name="desc" id="" cols="30" rows="10">{{$category->desc}}</textarea>
      {{-- @error('desc')
         {{$message}}
     @enderror --}}

     <img src="{{asset("storage/$category->image")}}"  width="150p" alt="">
     <input type="file" name="image" id="">
     <button type="submit">update</button>



    </form>

@endsection