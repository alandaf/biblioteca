<?php

namespace App\Http\Controllers;

use App\Models\Reader;
use Illuminate\Http\Request;

class ReaderController extends Controller
{
    public function index()
    {
        $readers = Reader::latest()->paginate(10);
        return view('readers.index', compact('readers'));
    }

    public function create()
    {
        return view('readers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_card' => 'required|string|unique:readers,id_card',
            'email' => 'nullable|email|unique:readers,email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        Reader::create($validated);

        return redirect()->route('readers.index')->with('success', 'Lector registrado con éxito.');
    }

    public function edit(Reader $reader)
    {
        return view('readers.edit', compact('reader'));
    }

    public function update(Request $request, Reader $reader)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'id_card' => 'required|string|unique:readers,id_card,' . $reader->id,
            'email' => 'nullable|email|unique:readers,email,' . $reader->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
        ]);

        $reader->update($validated);

        return redirect()->route('readers.index')->with('success', 'Datos del lector actualizados.');
    }

    public function destroy(Reader $reader)
    {
        $reader->delete();
        return redirect()->route('readers.index')->with('success', 'Lector eliminado.');
    }
    public function search(Request $request)
    {
        $q = $request->get('q');
        $readers = Reader::where('name', 'like', "%$q%")
            ->orWhere('email', 'like', "%$q%")
            ->orWhere('id_card', 'like', "%$q%")
            ->take(10)
            ->get();

        return response()->json($readers);
    }
}
