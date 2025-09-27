<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class StudentsExport implements FromArray, WithHeadings
{
    public function array(): array
    {
        $students = Student::with('faculty')->get();
        $data = [];
        foreach ($students as $s) {
            $data[] = [
                $s->id,
                $s->carnet,
                $s->first_name . ' ' . $s->last_name,
                $s->dpi,
                $s->type,
                $s->faculty ? $s->faculty->name : '',
            ];
        }
        return $data;
    }

    public function headings(): array
    {
        return ['ID', 'Carnet', 'Nombre', 'DPI', 'Tipo', 'Facultad'];
    }
}
