<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use App\Models\User; 

class ApiAuthController extends Controller
{
    public function register(Request $request){

        $validator=Validator::make($request->all(),[
           "name"=>"required|string|max:100",
           "email"=>"required|email|unique:users,email",
           "password"=>"required|string|min:6|confirmed",
        ]);
        if($validator->fails()){
            return response()->json([
                    "msg"=>$validator->errors()
                ],409);
        }

        $password=bcrypt($request->password);
        $access_token=Str::random(64);
        User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>$password,
            'access_token'=>$access_token

        ]);

        return response()->json([
            "msg"=>"user created successfully"
        ],200);
      
    }

    public function login(Request $request){

        $validator=Validator::make($request->all(),[
          "email"=>"required|email",
          "password"=>"required|string|min:6"
        ]);

        if($validator->fails()){
            return response()->json([
                "msg"=>$validator->errors()
            ],409);
        }

       $user=User::where("email","=",$request->email)->first();

       if($user != null){

        $passwordCheck=Hash::check($request->password, $user->password);
        if($passwordCheck){

            $access_token=Str::random(64);
            $user->update([
                "access_token"=>$access_token
            ]);

             return response()->json([
            "msg"=>" welcome back",
            'access_token'=>$access_token
        ],200);

        }else{
            return response()->json([
            "msg"=>"credintial not correct"
        ],404); 
        }
       }else{
        return response()->json([
            "msg"=>"credintial not correct"
        ],404);
       }
    }

    public function logout(Request $request){
          
                $access_token=$request->header("access_token");

                if($access_token != null){

                    $user= User::where("access_token","=",$access_token)->first();
                    if($user != null){
                        $user->update([
                            "access_token" => null
                        ]);
                        return response()->json([
                            "msg"=>"logged out successfully"
                         ],200);
                    }else{
                        return response()->json([
                            "msg"=>"access token  not correct"
                        ],409);
                    }
                }else{
                     return response()->json([
                    "msg"=>"access token  not found"
                ],404);
                }
        
    }
}
