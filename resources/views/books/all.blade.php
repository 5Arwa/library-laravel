 @extends('layout')

@section('title')
All Categories
@endsection

@section('content')
   
<h1>All Books</h1>
   <a href="{{url('books/create')}}" >add new book</a><br>

@include("success")

   <br>
    @foreach ($books as $book)
    

    <a href="{{url("books/show/$book->id")}}">{{$book->title}}</a><br>
        
    @endforeach

    {{$books->links()}}
@endsection