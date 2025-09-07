<?php
namespace App\Exports;

use App\Models\Kid;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithCustomStartCell;

class KidsGroupExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $groupId;

    public function __construct($groupId)
    {
        $this->groupId = $groupId;
    }

    /**
     * Retrieve all kids in the specified group.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Kid::whereHas('groups', function($query) {
            $query->where('groups.id', $this->groupId);
        })->get();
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
