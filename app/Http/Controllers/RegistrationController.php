<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Jobs\SendWelcomeEmail;
use Illuminate\Support\Facades\Log;

class RegistrationController extends Controller
{
        protected User $user;

    public function showRegistrationForm()
    {
        return view('register');
    }
    /**
     * Handle the user registration.
     */
    public function register(Request $request)
    {
        try {
            // Valida la entrada
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8',
            ]);

            // Crea un nuevo usuario
            $user = User::create($validated);

            // Despacha el job a la cola
            SendWelcomeEmail::dispatch($user);

            return back()->with('success', '¡Registro exitoso! El correo de bienvenida se está procesando.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Si la validación falla, redirige con los errores
            return back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            // Cualquier otro error de registro (ej. de base de datos)
            Log::error("Error de registro: " . $e->getMessage());
            return back()->with('error', 'Hubo un problema al registrar el usuario. Por favor, inténtalo de nuevo más tarde.');
        }
    }
}
