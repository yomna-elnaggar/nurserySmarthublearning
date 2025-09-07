<?php
namespace App\Exports;

use App\Models\Kid;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class KidsExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;
    /**
     * Retrieve all kids.
     *
     * @return \Illuminate\Support\Collection
     */

     public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    public function collection()
    {
        return Kid::where('nursery_id', $this->nurseryId)->get();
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
            __('columns.father'),
            __('columns.class_room'),
            __('columns.Group'),
            __('columns.status'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\Kid  $kid
     * @return array
     */
    public function map($kid): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $kid->name,
            $kid->parent->father_name ?? __('dashboard.nothing'),
            $kid->classroom->name ?? __('dashboard.nothing'),
            $kid->groups->pluck('name')->implode('-') ?? __('dashboard.nothing'),
            $kid->status,
        ];
    }
}
