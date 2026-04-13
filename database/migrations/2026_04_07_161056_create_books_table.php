<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('registration_number')->unique(); // Identificador principal
            $table->string('title');
            $table->string('isbn')->nullable();
            
            // Relación con Autor (Principal)
            $table->foreignId('author_id')->constrained()->onDelete('cascade');
            $table->text('additional_authors')->nullable(); // Menciones subsiguientes
            
            // Campos Bibliográficos
            $table->string('publication_place')->nullable();
            $table->string('publisher')->nullable();
            $table->string('edition')->nullable();
            $table->string('published_at')->nullable(); // String por flexibilidad de fechas
            $table->string('material_type')->nullable();
            $table->text('physical_description')->nullable();
            $table->string('dewey_code')->nullable(); // Clasificación Dewey (Ubicación)
            $table->string('language')->nullable();
            $table->integer('copies_count')->default(0);
            
            // Contenido y Notas
            $table->text('summary')->nullable();
            $table->text('notes')->nullable();
            $table->string('collection_type')->nullable();
            
            // Estado y Tipo (Dualidad Físico/Digital)
            $table->enum('status', ['available', 'borrowed', 'lost'])->default('available');
            $table->string('type')->default('physical'); // physical, digital, both
            $table->string('file_path')->nullable();
            $table->string('cover_image')->nullable();
            $table->boolean('has_copyright')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
