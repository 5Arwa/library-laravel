@extends('layout')

@section('title')
ADD Book
@endsection

@section('content')
    @include("errors")

    <h1>Add BOOK </h1>
    <form action="{{url('books')}}" method="post" enctype="multipart/form-data">
    @csrf
     <input type="text" name="title" value="{{old('title')}}" id="">
     {{-- @error('title')
         {{$message}}
     @enderror --}}
     <textarea name="desc" id="" cols="30" rows="10">{{old('desc')}}</textarea>
      {{-- @error('desc')
         {{$message}}
     @enderror --}}
          <input type="text" name="price" value="{{old('price')}}" id="">
          <select name="category_id" id="">
            @foreach ($categories as $category )
                <option value="{{$category->id}}">{{$category->title}}</option>
            @endforeach
          </select>

<input type="file" name="image" id="">
     <button type="submit">add</button>



    </form>
    @endsection
