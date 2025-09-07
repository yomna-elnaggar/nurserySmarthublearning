<?php

namespace App\Exports;

use App\Models\TeacherLeave;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TeacherLeaveExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;

    public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve filtered TeacherLeave records.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $nurseryId = $this->nurseryId;

        return TeacherLeave::whereHas('teacher', function ($query) use ($nurseryId) {
            $query->where('nursery_id', $nurseryId);
        })
        ->orderBy('date_from', 'desc')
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
            '#',
            __('dashboard.teachers') ,
            __('dashboard.Permission details') ,
            __('dashboard.date_from') ,
            __('dashboard.date_to') ,
            __('columns.action') ,
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\TeacherLeave  $leave
     * @return array
     */
    public function map($leave): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $leave->teacher->name ?? 'N/A',
            $leave->leave->type ?? 'N/A',
            $leave->date_from,
            $leave->date_to,
            $leave->action === 'Approved' ? __('dashboard.Approved') : __('dashboard.Rejected'),
        ];
    }
}
