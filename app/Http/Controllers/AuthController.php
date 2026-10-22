<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Muestra la página con el formulario de login.
     */
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    /**
     * Inicia sesión comprobando la contraseña con Hash::check,
     * creando un token y guardándolo en la sesión junto con el nombre de usuario.
     */
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Introduce un formato de correo electrónico válido.',
            'password.required' => 'La contraseña es obligatoria.',
        ]);

        $user = User::where('email', $credentials['email'])->first();

        // Hash::check para comprobar la contraseña
        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Las credenciales proporcionadas no son correctas.',
            ])->onlyInput('email');
        }

        // Regenerar la sesión para seguridad
        $request->session()->regenerate();

        // Generar un token único
        $token = Str::random(60);

        // session(['token' => $token, 'name' => $user->name]) para guardar datos permanentes en la sesión
        session([
            'token' => $token,
            'name' => $user->name,
        ]);

        return redirect()->intended('/')->with('status', 'Sesión iniciada correctamente.');
    }

    /**
     * Cierra sesión borrando la sesión y redirigiendo a la página de login.
     */
    public function logout(Request $request): RedirectResponse
    {
        // Información adicional para hacer logout:
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Has cerrado sesión con éxito.');
    }

    /**
     * Muestra el formulario para crear cuenta.
     */
    public function showRegisterForm(): View
    {
        return view('auth.register');
    }

    /**
     * Procesa el registro de un nuevo usuario e inicia sesión con token.
     */
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'password.required' => 'La contraseña es obligatoria.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'Las contraseñas no coinciden.',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'], // Automáticamente hasheado por el cast 'password' => 'hashed'
        ]);

        // Iniciar sesión guardando el token y nombre
        $request->session()->regenerate();
        $token = Str::random(60);

        session([
            'token' => $token,
            'name' => $user->name,
        ]);

        return redirect('/')->with('status', '¡Cuenta creada y sesión iniciada con éxito!');
    }
}
