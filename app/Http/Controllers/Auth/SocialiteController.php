<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Providers\RouteServiceProvider;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialiteController extends Controller
{
    /**
     * Redirigir el usuario a Google.
     */
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    /**
     * Manejar la respuesta de Google.
     */
    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();
            $email = $googleUser->getEmail();

            // Blindaje Institucional: Solo permitir el dominio @ippilotopardo.cl (Excepto Admin Principal)
            if (!Str::endsWith($email, '@ippilotopardo.cl') && $email !== 'andres.landa.f@gmail.com') {
                return redirect()->route('login')
                    ->with('error', 'Solo se permite el acceso con cuentas institucionales de @ippilotopardo.cl. Por favor, usa tu cuenta de Workspace.');
            }

            // Buscar si ya existe el usuario por google_id o por email
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $email)
                        ->first();

            if ($user) {
                // Actualizar google_id por si antes se registró manualmente
                $user->update(['google_id' => $googleUser->getId()]);
            } else {
                // Crear usuario nuevo (Lector Institucional por defecto)
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $email,
                    'role' => 'user', // Por defecto es lector
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)), // Contraseña aleatoria segura
                ]);
            }

            // --- SINCRONIZACIÓN CON TABLA DE LECTORES ---
            // Esto asegura que el usuario aparezca en la lista para préstamos
            \App\Models\Reader::updateOrCreate(
                ['email' => $user->email],
                ['name' => $user->name]
            );

            Auth::login($user);

            return redirect(RouteServiceProvider::HOME);

        } catch (\Exception $e) {
            return redirect()->route('login')
                ->with('error', 'Hubo un error al conectar con Google. Por favor, intenta de nuevo.');
        }
    }
}
