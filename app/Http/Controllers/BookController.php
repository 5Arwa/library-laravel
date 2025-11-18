<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Storage;

use App\Models\Book;
use App\Models\Category;

use Illuminate\Http\Request;

class BookController extends Controller
{
    //

    public function all(){
        
        $books=Book::paginate(2);
        return view("books.all",compact('books'));
    }

    public function show($id){
   $book=Book::findOrFail($id);

   return view("books.show",compact("book"));

    }

    public function create(){

        $categories=Category::all();

        return view("books.create",compact("categories"));

    }

    public function store(Request $request){

       $data=$request->validate([
         "title"=>"required |string|max:255",
         "desc"=>"required|string",
         "image"=>"required|image|mimes:png,jpg",
         "price"=>"required|numeric" ,
         "category_id"=>"required|exists:categories,id",


            ]);

           $data['image']=storage::putFile("books",$data['image']);
            $data['user_id']=1;
           Book::create($data);

       session()->flash("success","data inserted successfuly");

      return redirect(url('books')); 


    }
    public function edit($id){
        $book=Book::find($id);
       $categories= Category::all();

        return view('books.edit',compact('book','categories'));
    }
    
    public function update($id , Request $request){
        $data=$request->validate([
                "title"=>"required |string|max:255",
                "desc"=>"required|string",
                "image"=>"required|image|mimes:png,jpg",
                "price"=>"required|numeric" ,
                "category_id"=>"required|exists:categories,id",

        ]);

     $book=BOOK::findOrFail($id);

     if($request->has('image')){

        Storage::delete($book->image);
        $data['image']=storage::putFile('books',$data['image']);
     }

     $book->update($data);


     session()->flash("success","data updated successfully");

     return redirect(url("books/show/$book->id"));

    }

    public function delete($id){
        $book=Book::findOrFail($id);

        Storage::delete($book->image);
        $book->delete();

        session()->flash('success', "data deleted sucessfully");

       return redirect(url('books'));
    }
}
