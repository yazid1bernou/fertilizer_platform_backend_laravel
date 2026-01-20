<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Farmer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use App\Models\NationalFarmerRegistry;



class FarmerController extends Controller
{
   
      // function verify identity if national farmer exist 
      public function verifyIdentity (Request $request) {
           $validator = Validator::make($request->all() , [
             'national_farm_number' => 'required|string',
              'first_name_fr' => 'required|string',
              'last_name_fr' => 'required|string',
           ]);

             
            if($validator->fails()) {
              return response()->json([
                 'errors' => $validator->errors(),
              ] , 422);
            }
            
            $farmer_itentity = NationalFarmerRegistry::where('national_farm_number' , $request->national_farm_number)
                                                      ->where('first_name_fr' , $request->first_name_fr)
                                                      ->where('last_name_fr' , $request->last_name_fr)
                                                      ->where('is_used' , false)
                                                      ->first() ;
             
           

            if(!$farmer_itentity){
              return response()->json([
                'status' => false ,
                'message' => 'خطأ في المعلومات يرجى مراجعتها'
              ] , 404);
            }
          
            return response()->json([
              'status' => true ,
              'message' => 'تمت عملية التحقق بنجاح'
            ]);

      }

      // register new farmer 

      public function register (Request $request) {
           $validator = Validator::make($request->all(), [
                    'full_name' => 'required|string|max:255',
                    'email' => 'required|email|unique:users,email',
                    'phone' => 'nullable|string|max:20',
                    'password' => 'required|string|min:6|confirmed', // password_confirmation
                    'national_farm_number' => 'required|string|unique:farmers,national_farm_number' 
      ]);

      if ($validator->fails()) {
        return response()->json([
            'errors' => $validator->errors()
        ] , 422);
      }
     
      try {
        

       
 // create User 
          $user = User::create([
            'full_name' => $request->full_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'farmer',
            'is_active' => true
          ]);
          
          // create Farmer 
            Farmer::create([
            'user_id' => $user->id,
            'national_farm_number' => $request->national_farm_number
            ]);
            $token = $user->createToken('farmer_token')->plainTextToken;
            
            // update is_used to true 
            //NationalFarmerRegistry::update(['is_used' => true]) ;

            DB::commit();
          
            return response()->json([
                'message' => 'Farmer registered successfully !' ,
                 'token' => $token,
                 'role' => $user->role,
                 'user' => $user 
            ] , 201);
        }
       


      
         catch(\Exception $e) {
              DB::rollBack();
              return response()->json(['error' => $e->getMessage()], 500);
        }

      }
}
