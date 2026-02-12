<?php
namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminAuthLoginController extends Controller
{
    public function index()
    {
        return view('admin.admin-login');
    }

    public function register()
    {
        return view('admin.admin-register');
    }

    public function Adminauthenticate(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'email'=> 'required|email',
            'password'=> 'required',
        ]);

        if($validator->passes()){

            if(Auth::attempt([
                'email'=> $request->email,
                'password'=> $request->password,
                'role' => 'admin'
            ])){
                return redirect()->route('adminDashboard');
            }
            else{
                return redirect()->route('adminLogin')
                    ->with('error','Admin email or password incorrect');
            }
        }

        return redirect()->route('adminLogin')
            ->withInput()
            ->withErrors($validator);
    }

    // optional admin register
    public function processRegister(Request $request)
    {
        $validator = Validator::make($request->all(),[
            'name'=>'required',
            'email'=>'required|email|unique:users',
            'password'=>'required|confirmed',
        ]);

        if($validator->passes()){
            $user = new User();
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = Hash::make($request->password);

            $user->role = 'admin';

            $user->save();

            return redirect()->route('adminLogin')
                ->with('success','Admin created');
        }

        return redirect()->route('adminRegister')
            ->withInput()
            ->withErrors($validator);
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('adminLogin');
    }
}
