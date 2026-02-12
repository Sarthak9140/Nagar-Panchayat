<?php
namespace App\Http\Controllers;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function login()
    {
        return view('Login');
    }

    public function register()
    {
        return view('Register');
    }

    public function Accauthenticate(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email'=>'required|email',
            'password'=>'required',
        ]);

        if($validator->passes()){

            if(Auth::attempt([
                'email'=>$request->email,
                'password'=>$request->password,
                'role'=>'customer'
            ])){
                return redirect()->route('acc.dasboard');
            }
            else{
                return redirect()->route('acc.login')
                    ->with('error','User email or password incorrect');
            }
        }

        return redirect()->route('acc.login')
            ->withInput()
            ->withErrors($validator);
    }

    public function processRegister(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed',
        ]);

        if($validator->passes()){
            $user = new User();
            $user->name=$request->name;
            $user->email=$request->email;
            $user->password=$request->password; 

            $user->role='customer';

            $user->save();

            return redirect()->route('acc.login')
                ->with('success','Registered successfully');
        }

        return redirect()->route('account.register')
            ->withInput()
            ->withErrors($validator);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('acc.login');
    }
}
