<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

use App\Http\Controllers\Controller;
use Session;
use Hash;
use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Session\Session as SessionSession;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Hash as FacadesHash;
use Illuminate\Support\Facades\Redirect;


class LoginController extends Controller
{
    public function index(): View
    {
        return view('auth.login');
    }

    public function postLogin(Request $request)
    {
        if (Auth::attempt($request->only('email', 'password'))) {
            return redirect()->intended('products')-> withSuccess('Kamu berhasil login!');
        }
        
        return redirect()->back()
        ->withInput($request->only('email'))
        ->withErrors([
            'email' => 'Email atau password salah.',
            'password' => ' ',
        ]);
    }

    public function registration() : View
    {
        return view('auth.registration');    
    }

    public function postRegistration(Request $request): RedirectResponse
    {
        $request->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
        ]);

        $data = $request->all();
        $user = $this->create($data);

        Auth::login($user);

        return redirect("products")->withSuccess('Kamu berhasil login!');
    }

    public function create(array $data) 
    {
        return User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => Hash::make($data['password'])
        ]);    
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('login')->withSuccess('Anda telah berhasil logout.');
    }

    public function products()
    {
        if(Auth::check()){
            return view('products');
        }
        return redirect("login")->withSuccess('You do not have access!');
    }
}
