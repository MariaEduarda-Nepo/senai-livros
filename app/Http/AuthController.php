<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ], [
            'username.required' => 'Informe o usuário.',
            'password.required' => 'Informe a senha.',
        ]);

        $credentials = [
            'username' => $request->username,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('home'));
        }

        return back()->withErrors(['username' => 'Usuário ou senha incorretos.'])->withInput();
    }

    public function showCadastro()
    {
        return view('auth.cadastro');
    }

    public function cadastro(Request $request)
    {
        $request->validate([
    'name'     => 'required|string|max:100',  // ← adicione essa linha
    'username' => 'required|string|max:20|unique:users,username',
    're'       => 'nullable|string|max:20',
    'email'    => 'required|email|unique:users,email',
    'password' => 'required|string|min:6|confirmed',
]);

$user = User::create([
    'name'     => $request->name,      // ← vem do formulário
    'username' => $request->username,
    're'       => $request->re,
    'email'    => $request->email,
    'password' => bcrypt($request->password),
    'role'     => 'user',
]);

        Auth::login($user);
        return redirect()->route('home');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
