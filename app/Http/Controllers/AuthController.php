<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials + ['is_active' => true], $request->boolean('remember'))) {
            throw ValidationException::withMessages([
                'email' => 'Those credentials did not match our records.',
            ]);
        }

        $request->session()->regenerate();

        $user = $request->user();
        $destination = match ($user?->role) {
            'admin' => 'admin.dashboard',
            'faculty' => 'faculty.dashboard',
            'student' => 'student.dashboard',
            default => 'dashboard',
        };

        return redirect()->route($destination)->with('synclera_welcome', [
            'name' => $user?->name ?: 'there',
            'role' => match ($user?->role) {
                'admin' => 'Administrator workspace',
                'faculty' => 'Faculty workspace',
                'student' => 'Student workspace',
                default => 'Your workspace',
            },
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been signed out.');
    }
}
