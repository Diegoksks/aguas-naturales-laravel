<?php

namespace App\Http\Controllers;

use App\Models\Opinion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JuntaController extends Controller
{
    public function loginForm(): View
    {
        return view('junta.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email', 'max:254'],
            'password' => ['required', 'string', 'max:72'],
        ]);
        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'Revisa tu correo y contraseña.'])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('junta.index'));
    }

    public function index(): View
    {
        return view('junta.index', [
            'total' => Opinion::count(),
            'opinions' => Opinion::latest('id')->simplePaginate(15),
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('campaign.show');
    }
}
