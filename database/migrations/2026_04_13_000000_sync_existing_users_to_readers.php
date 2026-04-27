<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\User;
use App\Models\Reader;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Obtener todos los usuarios que no son administradores (opcional, pero mejor todos por si acaso)
        $users = User::all();

        foreach ($users as $user) {
            // Sincronizar con la tabla de lectores
            Reader::updateOrCreate(
                ['email' => $user->email],
                [
                    'name' => $user->name,
                    // Si el usuario tiene un cargo, podrías mapearlo a notas o algo, 
                    // pero por ahora lo dejamos simple para que aparezcan en la lista.
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No es necesario borrar los lectores al revertir, 
        // ya que podrían tener préstamos asociados.
    }
};
