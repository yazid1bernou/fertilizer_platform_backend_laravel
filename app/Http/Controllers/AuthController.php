<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
     public function login (Request $request) {
           $request->validate([
            'email' => 'required|email' ,
            'password' => 'required'
           ]);

           $user = User::where('email' , $request->email)->first();
           if (!$user || !Hash::check($request->password, $user->password)){
            return  response()->json([
                'message' => 'البريد الإلكتروني أو كلمة المرور غير صحيح'
            ] , 401);
           }
           if(!$user->is_active){
              return response()->json([
                'message' => 'حساب غير مفعل'
              ] , 403);
           }

           $token = $user->createToken('auth_token')->plainTextToken;

           return response()->json([
              'token' => $token ,
              'role' => $user->role ,
              'user' => $user 
           ]);
     }
}
