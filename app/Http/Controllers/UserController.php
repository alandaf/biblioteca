<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Listar todos los usuarios para administración.
     */
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('users.index', compact('users'));
    }

    /**
     * Mostrar formulario de creación.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Guardar nuevo usuario.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,librarian,user',
            'position' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'position' => $request->position,
        ]);

        // Sincronizar con Lectores para que aparezca en préstamos
        \App\Models\Reader::updateOrCreate(
            ['email' => $user->email],
            ['name' => $user->name]
        );

        return redirect()->route('users.index')
            ->with('success', "Usuario {$request->name} registrado correctamente.");
    }

    /**
     * Mostrar formulario de edición.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Actualizar usuario.
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:superadmin,librarian,user',
            'position' => 'nullable|string|max:100',
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'position' => $request->position,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        // Seguridad: Evitar que te quites el superadmin a ti mismo
        if ($user->id === auth()->id() && $request->role !== 'superadmin') {
            return back()->with('error', 'No puedes degradar tu propia cuenta de Super Usuario.');
        }

        $user->update($data);

        // Actualizar también en la tabla de lectores si existe
        \App\Models\Reader::where('email', $user->email)->update([
            'name' => $user->name,
            'email' => $user->email
        ]);

        return redirect()->route('users.index')
            ->with('success', "Datos de {$user->name} actualizados.");
    }

    /**
     * Eliminar usuario.
     */
    public function destroy(User $user)
    {
        if ($user->id === auth()->id()) {
            return back()->with('error', 'No puedes eliminar tu propia cuenta.');
        }

        $user->delete();
        return back()->with('success', "Usuario eliminado correctamente.");
    }

    /**
     * Mostrar formulario para carga masiva de personal.
     */
    public function importForm()
    {
        return view('users.import');
    }

    /**
     * Importar planilla de personal.
     */
    public function import(Request $request)
    {
        @set_time_limit(300);

        $request->validate([
            'import_file' => 'required|file|mimes:xlsx,csv,txt',
        ]);

        try {
            \Maatwebsite\Excel\Facades\Excel::import(new \App\Imports\UsersImport, $request->file('import_file'));
            return redirect()->route('users.index')->with('success', 'Personal cargado de forma masiva correctamente.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error al importar personal: ' . $e->getMessage());
        }
    }

    /**
     * Descargar planilla de ejemplo para carga masiva de personal.
     */
    public function downloadSample()
    {
        $filePath = public_path('samples/plantilla_personal.csv');
        if (file_exists($filePath)) {
            return response()->download($filePath, 'plantilla_personal.csv');
        }
        return back()->with('error', 'El archivo de plantilla no se encuentra disponible.');
    }
}
