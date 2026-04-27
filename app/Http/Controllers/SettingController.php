<?php

namespace App\Http\Controllers;

use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Artisan;

class SettingController extends Controller
{
    // ... index, updateTheme, updateGlobal ...

    public function runMigrations()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        try {
            Artisan::call('migrate', ['--force' => true]);
            return back()->with('success', 'Base de datos sincronizada correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al sincronizar la base de datos: ' . $e->getMessage());
        }
    }

    public function storageLink()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        try {
            Artisan::call('storage:link');
            return back()->with('success', 'Enlace de almacenamiento creado.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al crear el enlace: ' . $e->getMessage());
        }
    }
    public function index()
    {
        $settings = [];
        try {
            $settings = SiteSetting::all()->pluck('value', 'key');
        } catch (\Exception $e) {
            // La tabla no existe aún, cargamos ajustes vacíos para que la página no falle
            $settings = collect([]);
        }
        return view('settings.index', compact('settings'));
    }

    public function updateTheme(Request $request)
    {
        $request->validate([
            'theme_preference' => 'required|string|in:standard,ocean,emerald,midnight',
            'high_contrast' => 'boolean'
        ]);

        $user = Auth::user();
        $user->update([
            'theme_preference' => $request->theme_preference,
            'high_contrast' => $request->has('high_contrast')
        ]);

        return back()->with('success', 'Preferencias de visualización actualizadas.');
    }

    public function updateGlobal(Request $request)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }

        $data = $request->except('_token');

        foreach ($data as $key => $value) {
            SiteSetting::updateOrCreate(
                ['key' => $key],
                ['value' => $value, 'group' => 'email']
            );
        }

        return back()->with('success', 'Configuración global actualizada con éxito.');
    }
}
