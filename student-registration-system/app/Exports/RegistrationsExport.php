<?php

namespace App\Exports;

use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistrationsExport implements FromQuery, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    public function __construct(private array $filters = []) {}

    public function query()
    {
        $query = Registration::with(['student', 'course'])->orderByDesc('registered_at');

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }
        if (!empty($this->filters['course_id'])) {
            $query->where('course_id', $this->filters['course_id']);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#',
            'Student ID',
            'Student Name',
            'Student Email',
            'Course Code',
            'Course Name',
            'Credits',
            'Status',
            'Grade',
            'Registered At',
        ];
    }

    public function map($registration): array
    {
        static $row = 0;
        $row++;
        return [
            $row,
            $registration->student?->student_id ?? 'N/A',
            $registration->student?->full_name ?? 'N/A',
            $registration->student?->email ?? 'N/A',
            $registration->course?->course_code ?? 'N/A',
            $registration->course?->course_name ?? 'N/A',
            $registration->course?->credits ?? 'N/A',
            $registration->status,
            $registration->grade ?? '-',
            $registration->registered_at?->format('Y-m-d H:i:s'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'size' => 12]],
        ];
    }
}
