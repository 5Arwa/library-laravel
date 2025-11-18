<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; 
use App\Http\Resources\CategoryResource;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;


class ApiCategoryController extends Controller
{
    //

    public function all(){
        $categories=Category::all();
        return CategoryResource::collection($categories);
    }

    public function show($id){

    $category=Category::find($id);

    if($category == null){
        return  response()->json([
            "msg"=>"category not found"
        ],404);
    }

    return new CategoryResource($category);
    }

    public function store(Request $request){
      $validator=Validator::make($request->all(),[
            "title"=>'required|string|max:100',
            "desc"=>'required|string',
            "image"=>'required|image|mimes:png,jpg'
        ]);
        if($validator->fails()){

            return response()->json([
                "msg"=>$validator->errors()
            ],409);
        }
        $newName=Storage::putFile('categories',$request->image);

      $category= Category::create([
            "title"=>$request->title,
            "desc"=>$request->desc,
            "image"=>$newName,
            
        ]);

         return response()->json([
                'msg'=>"data created successfully",
                "category"=> new CategoryResource($category)
         ],201);




    }

    public function update(Request $request,$id){
      $validator= Validator::make($request->all(),[
        "title"=>'required|string|max:100',
        'desc'=>"required|string|max:255",
        "image"=>"image|mimes:png,jpg",
       ]);
         if($validator->fails()){

            return response()->json([
                "msg"=>$validator->errors()
            ],409);
         }

         $category=Category::find($id);


         if($category == null){

            return response()->json([
                "msg"=>"category not found"
            ],404);
         }
            if($request->has('image')){
                
                Storage::delete($category->image);
                $imageName=Storage::putFile('categories', $request->image);
            }

            $category->update([
              'title'=>$request->title,
              'desc'=>$request->desc,
              'image'=>$imageName
            ]);

            return response()->json([
                "msg"=>"data updated successfully",
                "category"=> new CategoryResource($category)
            ],201);
    }

    public function delete($id){

       $category=Category::find($id);

       if($category == null){

        return response()->json([
            "msg"=>'data not found'
        ],404);

       }

       storage::delete($category->image);

       $category->delete();

       return response()->json([
        "msg"=>"data deleted successfully"
       ],201);
    }
}
