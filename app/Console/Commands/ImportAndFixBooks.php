<?php

namespace App\Console\Commands;

use App\Models\Book;
use App\Models\Author;
use App\Models\Tag;
use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportAndFixBooks extends Command
{
    protected $signature = 'books:import-and-fix {file? : Path to the Excel file}';
    protected $description = 'Import missing books from Excel and fix data quality issues across all records';

    // ========================================================
    // DATA NORMALIZATION MAPS
    // ========================================================

    private array $materialTypeMap = [
        // Libro variants
        'libro'                          => 'Libro',
        'ibro'                           => 'Libro',
        'ñibro'                          => 'Libro',
        'libro referencia'               => 'Libro',
        // Texto variants
        'texto'                          => 'Texto',
        'texto '                         => 'Texto',
        'textp'                          => 'Texto',
        // Tablas
        'tablas'                         => 'Tablas',
        // Cartilla variants
        'cartilla'                       => 'Cartilla',
        'cartuilla material de estudio'  => 'Cartilla',
        'cartilla apuntes'               => 'Cartilla',
        'cartilla, informe'              => 'Cartilla',
        // Anuario
        'anuario'                        => 'Anuario',
        'alamanaque, anuario'            => 'Anuario',
        // Referencia
        'referencia'                     => 'Referencia',
        // Diccionario
        'diccionario acytualizado geografico' => 'Diccionario',
        'diccionario geografico'              => 'Diccionario',
        'diccionario geográfico'              => 'Diccionario',
        // Otros
        'fotocopia'                      => 'Fotocopia',
        'fotocopias'                     => 'Fotocopia',
        'seminario'                      => 'Seminario',
        'revista'                        => 'Revista',
        'discurso mes del mar'           => 'Discurso',
        'instituto hidrografico'         => 'Publicación Institucional',
    ];

    private array $languageMap = [
        'español'                 => 'Español',
        'espa?ol'                 => 'Español',
        'españokl'                => 'Español',
        'español,'                => 'Español',
        'español '                => 'Español',
        'inglés'                  => 'Inglés',
        'ingles'                  => 'Inglés',
        'engles'                  => 'Inglés',
        'ibglés'                  => 'Inglés',
        'español/inglés'          => 'Español/Inglés',
        'español/ inglés'         => 'Español/Inglés',
        'inglés - español'        => 'Español/Inglés',
        'inglés-  español'        => 'Español/Inglés',
        'inglés/español'          => 'Español/Inglés',
        'alemán/inglés'           => 'Alemán/Inglés',
        'español/portugues/italiano/inglés/francés/aleman' => 'Multilingüe',
        'v 161'                   => '',
    ];

    private array $collectionTypeMap = [
        'colección general'              => 'Colección General',
        'coleccón general'               => 'Colección General',
        'libro'                          => 'Colección General',
        'colección referencia'           => 'Colección Referencia',
        'colección  referencia'          => 'Colección Referencia',
        'referencia'                     => 'Colección Referencia',
        'refefencia'                     => 'Colección Referencia',
        'anuario referencia'             => 'Colección Referencia',
        'anuario material de referencia' => 'Colección Referencia',
        'texto'                          => 'Texto',
        'textp'                          => 'Texto',
        'texto ilustrativo'              => 'Texto',
        'texto informativo descriptiovo' => 'Texto',
        'fotocopias'                     => 'Fotocopias',
        'fotocvpias'                     => 'Fotocopias',
        'fotocvopias'                    => 'Fotocopias',
        'anuario'                        => 'Anuario',
        'apuntes cartilla'               => 'Cartilla',
        'cartilla apuntes'               => 'Cartilla',
        'cartilla'                       => 'Cartilla',
        'manuales'                       => 'Manuales',
        'seminario'                      => 'Seminario',
    ];

    public function handle()
    {
        $filePath = $this->argument('file')
            ?? base_path('Base de Datos  Biblioteca - Usuarios 2025 REVISADA.xlsx');

        if (!file_exists($filePath)) {
            $this->error("Archivo no encontrado: {$filePath}");
            return 1;
        }

        $this->info("📖 Leyendo archivo: {$filePath}");
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $rows = $sheet->toArray(null, true, true, false);

        // Remove header row
        array_shift($rows);
        $totalExcel = count($rows);
        $this->info("📊 Total de registros en Excel: {$totalExcel}");

        // Get existing registration numbers
        $existingRegNumbers = Book::pluck('registration_number')->map(fn($v) => trim((string)$v))->toArray();
        $this->info("📚 Libros existentes en BD: " . count($existingRegNumbers));

        $imported = 0;
        $skipped = 0;
        $errors = 0;

        $bar = $this->output->createProgressBar($totalExcel);
        $bar->start();

        foreach ($rows as $row) {
            try {
                $regNumber = trim((string)($row[1] ?? ''));
                if (empty($regNumber)) {
                    $skipped++;
                    $bar->advance();
                    continue;
                }

                // Check if already exists
                if (in_array($regNumber, $existingRegNumbers)) {
                    $bar->advance();
                    continue;
                }

                // Normalize data
                $authorName = $this->normalizeAuthor(trim((string)($row[3] ?? '')));
                $author = Author::firstOrCreate(['name' => $authorName]);

                $rawMaterialType = trim((string)($row[5] ?? ''));
                $normalizedMaterialType = $this->normalizeMaterialType($rawMaterialType);

                $type = 'physical';
                if (stripos($rawMaterialType, 'digital') !== false || stripos($rawMaterialType, 'pdf') !== false || stripos($rawMaterialType, 'mixto') !== false) {
                    $type = stripos($rawMaterialType, 'mixto') !== false ? 'both' : 'digital';
                }

                $book = Book::create([
                    'registration_number'  => $regNumber,
                    'title'                => trim((string)($row[2] ?? 'Sin Título')),
                    'isbn'                 => trim((string)($row[12] ?? '')),
                    'author_id'            => $author->id,
                    'additional_authors'   => trim((string)($row[4] ?? '')),
                    'material_type'        => $normalizedMaterialType,
                    'edition'              => trim((string)($row[6] ?? '')),
                    'publication_place'    => trim((string)($row[7] ?? '')),
                    'publisher'            => trim((string)($row[8] ?? '')),
                    'published_at'         => trim((string)($row[9] ?? '')),
                    'physical_description' => trim((string)($row[10] ?? '')),
                    'notes'                => trim((string)($row[11] ?? '')),
                    'dewey_code'           => trim((string)($row[13] ?? '')),
                    'language'             => $this->normalizeLanguage(trim((string)($row[14] ?? ''))),
                    'copies_count'         => intval($row[15] ?? 0),
                    'summary'              => trim(((string)($row[16] ?? '')) . "\n\n" . ((string)($row[17] ?? ''))),
                    'collection_type'      => $this->normalizeCollectionType(trim((string)($row[19] ?? ''))),
                    'status'               => 'available',
                    'type'                 => $type,
                ]);

                // Materias (Tags) - Column 18
                $this->syncTags($book, $row[18] ?? '');

                $imported++;
            } catch (\Exception $e) {
                $errors++;
                $this->newLine();
                $this->warn("  ⚠ Error fila reg#{$regNumber}: {$e->getMessage()}");
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);

        $this->info("✅ Importados: {$imported} nuevos libros");
        $this->info("⏭  Ya existían: " . ($totalExcel - $imported - $skipped - $errors));
        $this->info("⏭  Sin número de registro: {$skipped}");
        if ($errors > 0) {
            $this->warn("❌ Errores: {$errors}");
        }

        // ========================================================
        // PHASE 2: FIX DATA QUALITY IN ALL EXISTING RECORDS
        // ========================================================
        $this->newLine();
        $this->info("🔧 FASE 2: Corrigiendo calidad de datos en TODOS los registros...");

        $fixedMaterial = 0;
        $fixedLanguage = 0;
        $fixedCollection = 0;

        Book::chunk(100, function ($books) use (&$fixedMaterial, &$fixedLanguage, &$fixedCollection) {
            foreach ($books as $book) {
                $updates = [];

                // Fix material_type
                $normalized = $this->normalizeMaterialType($book->material_type);
                if ($normalized !== $book->material_type) {
                    $updates['material_type'] = $normalized;
                    $fixedMaterial++;
                }

                // Fix language
                $normalized = $this->normalizeLanguage($book->language);
                if ($normalized !== $book->language) {
                    $updates['language'] = $normalized;
                    $fixedLanguage++;
                }

                // Fix collection_type
                $normalized = $this->normalizeCollectionType($book->collection_type);
                if ($normalized !== $book->collection_type) {
                    $updates['collection_type'] = $normalized;
                    $fixedCollection++;
                }

                if (!empty($updates)) {
                    $book->update($updates);
                }
            }
        });

        $this->info("  📝 Tipo de material corregido: {$fixedMaterial} registros");
        $this->info("  🌐 Idioma corregido: {$fixedLanguage} registros");
        $this->info("  📂 Tipo de colección corregido: {$fixedCollection} registros");

        $totalFixed = $fixedMaterial + $fixedLanguage + $fixedCollection;
        $this->newLine();
        $this->info("🎉 Proceso completo. {$imported} libros importados, {$totalFixed} correcciones de calidad aplicadas.");

        // Final stats
        $this->newLine();
        $this->info("📊 ESTADÍSTICAS FINALES:");
        $this->info("  Total libros en BD: " . Book::count());
        $this->info("  Total autores en BD: " . Author::count());
        $this->info("  Total materias (tags) en BD: " . Tag::count());

        return 0;
    }

    private function normalizeMaterialType(string $value): string
    {
        if (empty($value)) return 'Libro';
        $key = mb_strtolower(trim($value));
        return $this->materialTypeMap[$key] ?? ucfirst($value);
    }

    private function normalizeLanguage(string $value): string
    {
        if (empty($value)) return '';
        $key = mb_strtolower(trim($value));
        return $this->languageMap[$key] ?? $value;
    }

    private function normalizeCollectionType(string $value): string
    {
        if (empty($value)) return '';
        $key = mb_strtolower(trim($value));
        return $this->collectionTypeMap[$key] ?? $value;
    }

    private function normalizeAuthor(string $value): string
    {
        if (empty($value)) return 'Anónimo';
        return $value;
    }

    private function syncTags(Book $book, $materias): void
    {
        if (empty($materias)) return;

        $parts = preg_split('/[,|\n\r]+|(?<=\s)-(?=\s)/', (string)$materias);
        $tagIds = [];
        foreach ($parts as $part) {
            $tagName = trim($part);
            if (!empty($tagName)) {
                $tagName = substr($tagName, 0, 255);
                $tag = Tag::firstOrCreate(['name' => $tagName]);
                $tagIds[] = $tag->id;
            }
        }
        if (!empty($tagIds)) {
            $book->tags()->sync($tagIds);
        }
    }
}
