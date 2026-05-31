<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function Register()
    {
        return view('User.Register');
    }

    public function GetRegister(Request $request)
    {

        $Rules = [

         'name'            => 'required|string',
         'email'           => 'required|email|unique:users,email',
         'password'        => 'required|min:6|confirmed',
         'password_confirmation' => 'required|min:6',
    ];
    
    $validator = Validator::make($request->all() , $Rules);
  
    if($validator->fails()){
        return response()->json(['status_code'=> 2, 'message' => $validator->errors()->first()]);
    }

        $data = [
           'user_type'    =>  0,
           'user_details' => 'User',
           'name'         =>  $request -> name,
           'email'        =>  $request -> email,
           'password'     =>  Hash::make($request->password),
           'created_at'  =>  now(),
           'updated_at'   =>  now(),
    ];
      $Result = DB::table('users')->insert($data);

    if($Result){
         
    return response()->json(['status_code' => 1, 'message' => 'Ragister Succesfull' ,  'redirect_url' => route('User.Login')]);
    }else{
        return response()->json(['status_code' => 0, 'message' => 'Invelid User']);
    }

    }



    public function Login()
    {
        return view('User.Login');
    }

    public function GetLogin(Request $request)
    {
          $Rules = [

            'email'    =>  'required|email',
            'password' =>  'required|min:6',

        ];
          $validator = Validator::make($request->all() , $Rules);
        if($validator->fails()){
            return response()->json(['status_code' =>2, 'message' => $validator->errors()->first()]);
        }

        
        $credetials = $request->only('email', 'password');

         if(Auth::attempt($credetials)){
            $user = Auth::user();

         if($user->user_type == 0){
           $redirect_url = route('User.home');

                return response()->json(['status_code' => 1,'message' => 'Login Successful','redirect_url' => $redirect_url]);
        } else{
            Auth::logout();
              return response()->json(['status_code' => 0, 'message' => ' credetaials accces']);
        }

        }
          return response()->json(['status_code' => 2, 'message' => 'Invelid acces']);
    }


    public function Search()
    {
        return view('User.Search');
    }


    public function Logout()
    {
        Auth::logout();
        return redirect()->route('User.Login');
        
    }
}
