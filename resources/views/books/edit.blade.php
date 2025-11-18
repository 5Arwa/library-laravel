@extends('layout')

@section('title')
Edit Book
@endsection

@section('content')
   @include("errors")
    <h1>Edit Book</h1>

    <form action="{{url("books/{$book->id}")}}" method="post"  enctype="multipart/form-data">
    @csrf
    @method('PUT')
     <input type="text" name="title" value="{{$book->title}}" id="">
     {{-- @error('title')
         {{$message}}
     @enderror --}}
     <textarea name="desc" id="" cols="30" rows="10">{{$book->desc}}</textarea>
      {{-- @error('desc')
         {{$message}}
     @enderror --}}
     <input type="text" name="price" value="{{$book->price}}" id="">

<select name="category_id" id="">
<option value="{{$book->category->id}}"> {{$book->category->title}}</option>
    @foreach ($categories as $category )
    <option value="{{$category->id}}">
        {{$category->title}}
    </option>
        
    @endforeach
</select>

     <img src="{{asset("storage/$book->image")}}"  width="150p" alt="">
     <input type="file" name="image" id="">
     <button type="submit">update</button>



    </form>

@endsection