<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Crear categorías base
        $categories = ['General', 'Referencia', 'Literatura', 'Ciencias', 'Historia', 'Arte', 'Tecnología'];
        foreach ($categories as $name) {
            \App\Models\Category::firstOrCreate(['name' => $name]);
        }

        \App\Models\User::updateOrCreate(
            ['email' => 'andres.landa.f@gmail.com'],
            [
                'name' => 'Andrés Landa',
                'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
                'role' => 'admin'
            ]
        );

        $this->call(ExcelImportSeeder::class);
    }
}
