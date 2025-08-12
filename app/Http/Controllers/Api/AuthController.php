<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AuthController extends \Illuminate\Routing\Controller
{
    //
   public function __contruct(){
  
   }
    public function login(Request $request){
      $request->validate([
             "email"=>"required",
             "password",
      ]);

      $user=User::where('email',$request->email)->first();

      if(!$user){
        throw ValidationException::withMessages([
            'eamil'=>['The provided credentials are incorrect']
        ]);
      }

      if(!Hash::check($request->password,$user->password)){
         throw ValidationException::withMessages([
            'eamil'=>['The provided credentials are incorrect']
        ]);
      };

       $token=$user->createToken('api-token')->plainTextToken;

       return response()->json(['token'=>$token]
        
       );

    }
    public function logout(Request $request){
      $request->user()->tokens()->delete();

      return response()->json(
        [
          'message'=>'logged out successfully'
        ]
      );
    }
}
