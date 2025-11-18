   @extends('layout')

@section('title')
Show Category {{$category->title}}
@endsection

@section('content')
   
   
  

    @include("success")

     <h1>Show Category {{$category->title}}</h1> <br>

    {{$category->title}}<br>
    {{$category->desc}}

    <img src="{{asset("storage/$category->image")}}" width="150p" alt="">
    
<a href="{{ url("categories/edit/{$category->id}") }}">edit</a><br>


   <a href="{{url('categories')}}">back</a> 
   <form action="{{ url("categories/{$category->id}") }}" method="post">
@csrf
@method("delete")
<button type="submit">delete</button>
</form>
        
   
@endsection