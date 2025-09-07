<?php

namespace App\Exports;

use App\Models\Salary;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryExport implements FromCollection, WithHeadings
{
    private $nursery_id;



    public function __construct($nursery_id)
    {
        $this->nursery_id = $nursery_id;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Salary::with('model')->where('nursery_id', $this->nursery_id)->get()->map(function ($salary) {
            return [
                'Name'          => $salary->model->name ?? 'N/A',
                'Base Salary'   => $salary->base_salary,
                'bonus'         => $salary->bonus,
                'deductions'    => $salary->deductions,
                'Month'         => $salary->month,
                'net_salary'    => $salary->net_salary,
            ];
        });
    }

    public function headings(): array
    {
        return [
            __('columns.name'),
            __('Base Salary'),
            __('bonus'),
            __('deductions'),
            __('Month'),
            __('net_salary'),
        ];
    }
}
