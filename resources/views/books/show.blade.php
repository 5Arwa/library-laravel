   @extends('layout')

@section('title')
Show Book {{$book->title}}
@endsection

@section('content')
   
   
  

    @include("success")

     <h1>Show Book {{$book->title}} - Category {{$book->category->title}}</h1> <br>

    {{$book->title}}<br>
    {{$book->desc}}

    <img src="{{asset("storage/$book->image")}}" width="150p" alt="">
    
<a href="{{ url("books/edit/{$book->id}") }}">edit</a><br>


   <a href="{{url('books')}}">back</a> 
   <form action="{{ url("books/{$book->id}") }}" method="post">
@csrf
@method("delete")
<button type="submit">delete</button>
</form>
        
   
@endsection