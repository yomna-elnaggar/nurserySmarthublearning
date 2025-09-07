<?php

namespace App\Exports;

use App\Models\Report;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

use Illuminate\Support\Collection;

class ReportExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $collection;

    public function __construct(Collection $collection)
    {
        $this->collection = $collection;
    }

    public function collection()
    {
        return $this->collection;
    }

    public function headings(): array
    {
        return [
            '-',
            __('columns.name'),
            __('dashboard.Activity'),
            __('dashboard.Food Management'),
            __('dashboard.Nap Time'),
            __('dashboard.Toilet'),
            __('dashboard.Comments'),
        ];
    }

    public function map($report): array
    {
        $this->rowNumber++;

        $kidName = $report->kid?->name ?? '-';

        $activity = $report->activity 
            ? trans('dashboard.' . $report->activity) 
            : trans('dashboard.nothing');

        $foodData = json_decode($report->food_management ?? '[]', true);
        $foodManagement = is_array($foodData) && count($foodData) > 0
            ? implode(' - ', array_map(fn($item) => trans('dashboard.' . $item), $foodData))
            : trans('dashboard.nothing');

        $napTime = ($report->nap_from && $report->nap_to)
            ? $report->nap_from . ' - ' . $report->nap_to
            : trans('dashboard.nothing');

        $toilet = $report->toilet_type
            ? trans('dashboard.' . $report->toilet_type) . " (" . trans('dashboard.Toilet') . ") " . $report->toilet_from . " - " . $report->toilet_to
            : trans('dashboard.nothing');

        $comments = $report->Comments ?? trans('dashboard.nothing');

        return [
            $this->rowNumber,
            $kidName,
            $activity,
            $foodManagement,
            $napTime,
            $toilet,
            $comments,
        ];
    }
}