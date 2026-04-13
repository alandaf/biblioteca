<?php

namespace App\Imports;

use App\Models\Book;
use App\Models\Author;
use App\Models\Tag;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class BooksImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 2;
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // $row[1] = Número de registro
        $regNumber = trim($row[1] ?? '');
        if (empty($regNumber)) return null;

        // Autor (1ª Mención)
        $authorName = trim($row[3] ?? 'Anónimo');
        $author = Author::firstOrCreate(['name' => $authorName]);

        // Detectar tipo (Digital / Físico) basado en la columna 5 (Material Type)
        $rawMaterialType = trim((string)($row[5] ?? ''));
        $type = 'physical';
        if (stripos($rawMaterialType, 'digital') !== false || stripos($rawMaterialType, 'pdf') !== false || stripos($rawMaterialType, 'mixto') !== false) {
            $type = stripos($rawMaterialType, 'mixto') !== false ? 'both' : 'digital';
        }

        $book = Book::updateOrCreate(
            ['registration_number' => $regNumber],
            [
                'title'                => trim((string)($row[2] ?? 'Sin Título')),
                'isbn'                 => trim((string)($row[12] ?? '')),
                'author_id'            => $author->id,
                'additional_authors'   => trim((string)($row[4] ?? '')),
                'material_type'        => $rawMaterialType,
                'edition'              => trim((string)($row[6] ?? '')),
                'publication_place'    => trim((string)($row[7] ?? '')),
                'publisher'            => trim((string)($row[8] ?? '')),
                'published_at'         => trim((string)($row[9] ?? '')),
                'physical_description' => trim((string)($row[10] ?? '')),
                'notes'                => trim((string)($row[11] ?? '')),
                'dewey_code'           => trim((string)($row[13] ?? '')),
                'language'             => trim((string)($row[14] ?? '')),
                'copies_count'         => intval($row[15] ?? 0),
                'summary'              => trim(((string)($row[16] ?? '')) . "\n\n" . ((string)($row[17] ?? ''))),
                'collection_type'      => trim((string)($row[19] ?? '')),
                'status'               => 'available',
                'type'                 => $type,
            ]
        );

        // Materias (Tags) - Columna 18
        if (!empty($row[18])) {
            // Dividir por comas, saltos de línea, tuberías (|) o guiones rodeados de espacio ( - )
            $materias = preg_split('/[,|\n\r]+|(?<=\s)-(?=\s)/', (string)$row[18]);
            $tagIds = [];
            foreach ($materias as $materia) {
                $tagName = trim($materia);
                if (!empty($tagName)) {
                    $tagName = substr($tagName, 0, 255);
                    $tag = Tag::firstOrCreate(['name' => $tagName]);
                    $tagIds[] = $tag->id;
                }
            }
            $book->tags()->sync($tagIds);
        }

        return $book;
    }
}
