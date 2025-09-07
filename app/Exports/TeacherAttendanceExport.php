<?php

namespace App\Exports;

use App\Models\TeacherAttendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeacherAttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;

    public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve filtered TeacherAttendance records.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $nurseryId = $this->nurseryId;
        return TeacherAttendance::whereHas('teacher', function ($query) use ($nurseryId) {
            $query->where('nursery_id', $nurseryId);
        })->orderBy('date', 'desc')->get();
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
            __('dashboard.Check In'),
            __('dashboard.Check Out'),
            __('dashboard.Late'),
            __('dashboard.Half Day'),
            __('dashboard.Type'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\TeacherAttendance  $attendance
     * @return array
     */
    public function map($attendance): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $attendance->teacher->name ?? 'N/A',
            $attendance->date,
            $attendance->check_in,
            $attendance->check_out,
            $attendance->late === 'yes' ? 'Yes' : 'No',
            $attendance->half_day === 'yes' ? 'Yes' : 'No',
            $attendance->type,
        ];
    }
}
