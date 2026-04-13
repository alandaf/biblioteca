<?php

namespace App\Imports;

use App\Models\Loan;
use App\Models\Book;
use App\Models\Reader;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithStartRow;

class LoansImport implements ToModel, WithStartRow
{
    public function startRow(): int
    {
        return 5; 
    }

    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        $readerName = trim((string)($row[3] ?? ''));
        $bookTitle  = trim((string)($row[6] ?? ''));

        if (empty($readerName) || empty($bookTitle)) {
            return null;
        }

        // 1. Encontrar o crear Lector
        $reader = Reader::firstOrCreate(
            ['name' => $readerName],
            ['email' => strtolower(str_replace(' ', '.', $readerName)) . '@example.com']
        );

        // 2. Encontrar Libro por título
        $book = Book::where('title', 'like', "%$bookTitle%")->first();

        // Si no existe, probamos con una búsqueda sin espacios extra o caracteres raros
        if (!$book) {
            $book = Book::where('title', 'like', '%' . substr($bookTitle, 0, 10) . '%')->first();
        }

        if (!$book) {
            return null;
        }

        // 3. Procesar fechas
        $loanDate = $this->transformDate($row[1]);
        $returnDate = $this->transformDate($row[8] ?? null);

        return new Loan([
            'book_id'     => $book->id,
            'reader_id'   => $reader->id,
            'loan_date'   => $loanDate ?? now(),
            'due_date'    => $loanDate ? $loanDate->copy()->addDays(7) : now()->addDays(7),
            'return_date' => $returnDate,
            'status'      => $returnDate ? 'returned' : 'active',
        ]);
    }

    private function transformDate($value)
    {
        if (empty($value)) return null;

        try {
            // Si el valor es numérico (fecha de Excel), usar el helper de PhpSpreadsheet
            if (is_numeric($value)) {
                return Carbon::instance(\PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($value));
            }
            return Carbon::parse($value);
        } catch (\Exception $e) {
            return null;
        }
    }
}
