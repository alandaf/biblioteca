<?php

namespace Database\Seeders;

use App\Models\AcademicArea;
use Illuminate\Database\Seeder;

class AcademicAreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Limpiamos los anteriores para no duplicar si hay cambios de nombre
        AcademicArea::truncate();

        $areas = [
            [
                'name' => '01 Material antiguo',
                'description' => 'Archivo histórico y textos de referencia previos.',
                'icon' => '🏛️',
                'order' => 1
            ],
            [
                'name' => '02 Asignaturas Cubierta',
                'description' => 'Documentación para la especialidad de Cubierta / Puente.',
                'icon' => '⚓',
                'order' => 2
            ],
            [
                'name' => '03 Asignaturas Máquinas',
                'description' => 'Material para la especialidad de Ingeniería y Máquinas Marinas.',
                'icon' => '⚙️',
                'order' => 3
            ],
            [
                'name' => '06 Procedimientos',
                'description' => 'Guías oficiales, protocolos y normativas institucionales.',
                'icon' => '📋',
                'order' => 4
            ],
            [
                'name' => '07 Textos varios',
                'description' => 'Libros complementarios, leyes y cultura naval.',
                'icon' => '📚',
                'order' => 5
            ],
            [
                'name' => '08 Asignaturas Logística',
                'description' => 'Especialidad de Logística y Operaciones Marítimas.',
                'icon' => '📦',
                'order' => 6
            ],
        ];

        foreach ($areas as $area) {
            AcademicArea::create($area);
        }
    }
}
