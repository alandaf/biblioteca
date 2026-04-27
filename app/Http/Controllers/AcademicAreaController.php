<?php

namespace App\Http\Controllers;

use App\Models\AcademicArea;
use Illuminate\Http\Request;

class AcademicAreaController extends Controller
{
    /**
     * Vista pública para alumnos.
     */
    public function index()
    {
        if (\App\Models\SiteSetting::getValue('enable_digital_repository', '1') === '0') {
            abort(404);
        }
        $areas = AcademicArea::orderBy('order')->orderBy('name')->get();
        return view('academic.index', compact('areas'));
    }

    /**
     * Vista de visor de Drive para una asignatura.
     */
    public function show(AcademicArea $academicArea)
    {
        if (\App\Models\SiteSetting::getValue('enable_digital_repository', '1') === '0') {
            abort(404);
        }
        return view('academic.show', [
            'area' => $academicArea
        ]);
    }

    /**
     * Vista de administración (solo admin).
     */
    public function manage()
    {
        $areas = AcademicArea::orderBy('order')->orderBy('name')->get();
        return view('academic.manage', compact('areas'));
    }

    public function create()
    {
        return view('academic.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'drive_id' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'order' => 'integer'
        ]);

        $data = $request->all();
        $data['drive_id'] = $this->extractDriveId($data['drive_id']);

        AcademicArea::create($data);

        return redirect()->route('academic.manage')->with('success', 'Ruta académica creada correctamente.');
    }

    public function edit(AcademicArea $academicArea)
    {
        return view('academic.edit', ['area' => $academicArea]);
    }

    public function update(Request $request, AcademicArea $academicArea)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'drive_id' => 'required|string|max:255',
            'description' => 'nullable|string',
            'icon' => 'nullable|string',
            'order' => 'integer'
        ]);

        $data = $request->all();
        $data['drive_id'] = $this->extractDriveId($data['drive_id']);

        $academicArea->update($data);

        return redirect()->route('academic.manage')->with('success', 'Ruta académica actualizada.');
    }

    private function extractDriveId($input)
    {
        // Si es una URL completa de Drive, extraer el ID
        if (strpos($input, 'drive.google.com') !== false) {
            // Patrón para carpetas: /folders/ID
            if (preg_match('/folders\/([a-zA-Z0-9_-]+)/', $input, $matches)) {
                return $matches[1];
            }
            // Patrón para enlaces abiertos: id=ID
            if (preg_match('/id=([a-zA-Z0-9_-]+)/', $input, $matches)) {
                return $matches[1];
            }
        }
        
        // Si no es URL, devolver el input limpio (asumimos que ya es el ID)
        return trim($input);
    }

    public function destroy(AcademicArea $academicArea)
    {
        $academicArea->delete();
        return redirect()->route('academic.manage')->with('success', 'Ruta académica eliminada.');
    }
}
