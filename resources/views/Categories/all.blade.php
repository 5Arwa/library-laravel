 @extends('layout')

@section('title')
All Categories
@endsection

@section('content')
   
<h1>All Categories</h1>
   <a href="{{url('categories/create')}}" >add new category</a><br>

@include("success")

   <br>
    @foreach ($categories as $category)
    

    <a href="{{url("categories/show/$category->id")}}">{{$category->title}}</a><br>
        
    @endforeach

    {{$categories->links()}}
@endsection