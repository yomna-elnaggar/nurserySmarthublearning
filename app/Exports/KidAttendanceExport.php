<?php

namespace App\Exports;

use App\Models\KidAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KidAttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;
  

    public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve filtered KidAttendance records.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $nurseryId = $this->nurseryId;
     

        return KidAttendance::whereHas('kid', function ($query) use ($nurseryId) {
            $query->where('nursery_id', $nurseryId);
        })
        ->orderBy('date', 'desc')
        ->get();
    }

    /**
     * Define the headings for the columns.
     *
     * @return array
     */
    public function headings(): array
    {
        return [
            '-',
            __('columns.name'),
            __('dashboard.Date'),
            __('dashboard.Type'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\KidAttendance  $attendance
     * @return array
     */
    public function map($attendance): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $attendance->kid->name ?? 'N/A',
            $attendance->date,
            $attendance->type,
        ];
    }
}
