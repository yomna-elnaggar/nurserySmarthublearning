<?php
namespace App\Exports;

use App\Models\Teacher;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class TeacherExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;

    public function __construct($nurseryId = null)
   {
       $this->nurseryId = $nurseryId;
   }
    /**
     * Retrieve all Teachers.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Teacher::where('nursery_id', $this->nurseryId)->get();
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
            __('columns.phone_number'),
            __('columns.class_room'),
            __('columns.Group'),
            __('columns.status'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\Teacher  $Teacher
     * @return array
     */
    public function map($Teacher): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $Teacher->name,
            $Teacher->phone_number,
            $Teacher->classrooms->pluck('name')->implode('-') ?? __('dashboard.nothing'),
            $Teacher->groups->pluck('name')->implode('-') ?? __('dashboard.nothing'),
            $Teacher->status,
        ];
    }
}
