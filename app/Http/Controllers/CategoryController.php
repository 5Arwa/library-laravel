<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //

    public function all(){
       $categories= Category::paginate(2);

       return view('Categories.all')->with('categories',$categories);
    }
    public function show($id){
       $category= Category::find($id);

       return view('Categories.show',compact('category'));
    }

    public function create(){

      return view('Categories.create');
    }

     public function store(Request $request){
     $data=$request->validate([
         "title"=>"required |string|max:255",
         "desc"=>"required|string",
         "image"=>"required|image|mimes:png,jpg"
       ]);

       $data['image']=storage::putFile("categories",$data['image']);

       Category::create($data);

       session()->flash("success","data inserted successfuly");

      return redirect(url('categories'));
     
    }
     public function edit($id){
       $category= Category::find($id);

       return view('Categories.edit',compact('category'));
    }

     public function update($id , Request $request){

      $data=$request->validate([
         "title"=>"required |string|max:255",
         "desc"=>"required|string",
         "image"=>"image|mimes:png,jpg"
        
       ]);
       $category= Category::find($id);

       if($request->has("image")){

        Storage::delete($category->image);
        $data["image"]=Storage::putFile("categories", $data["image"]);
       }

       $category->update($data);
        session()->flash("success","data updated successfuly");


      return redirect(url("categories/show/{$category->id}"));
    }

    public function delete($id){

      $category=Category::findOrFail($id);
      if (!empty($book->image)) {
    Storage::delete($category->image);
}
      
      $category->delete();
       session()->flash("success","data deleted successfuly");

      return  redirect(url('categories'));

    }

}


