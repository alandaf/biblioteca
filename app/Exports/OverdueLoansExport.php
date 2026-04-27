<?php

namespace App\Exports;

use App\Models\Loan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OverdueLoansExport implements FromCollection, WithHeadings, WithMapping
{
    public function collection()
    {
        return Loan::with(['book', 'reader'])
            ->where('status', 'active')
            ->where('due_date', '<', now())
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID Préstamo',
            'Libro',
            'Nro Registro',
            'Lector',
            'Correo Lector',
            'Fecha Préstamo',
            'Fecha Vencimiento',
            'Días de Retraso'
        ];
    }

    public function map($loan): array
    {
        return [
            $loan->id,
            $loan->book->title,
            $loan->book->registration_number,
            $loan->reader->name,
            $loan->reader->email,
            $loan->loan_date->format('d/m/Y'),
            $loan->due_date->format('d/m/Y'),
            now()->diffInDays($loan->due_date)
        ];
    }
}
