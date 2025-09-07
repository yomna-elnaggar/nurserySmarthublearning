<?php

namespace App\Exports;

use App\Models\Expenses;
use App\Models\KidInvoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class OverviewExport implements FromCollection, WithHeadings, WithMapping
{
    private $nurseryId;
    private $rowNumber = 0;

    /**
     * Constructor to accept nursery_id.
     *
     * @param int|null $nurseryId
     */
    public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve all data based on nursery_id.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $expenses = Expenses::where('nursery_id', $this->nurseryId)->get();

        $invoices = KidInvoice::whereHas('kid', function ($q) {
            $q->where('nursery_id', $this->nurseryId);
        })->get();

        return $expenses->concat($invoices);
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
            __('invoice.name'),
            __('invoice.Date'), 
            __('invoice.Item'),
            __('invoice.Amount'), 
            __('invoice.Comments'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  mixed  $data
     * @return array
     */
    public function map($data): array
    {
        $this->rowNumber++;
        $name = $data instanceof Expenses
            ? ($data->name ?? $data->employee->name ?? $data->teacher->name ?? '-')
            : ($data->kid->name ?? '-');

        $date = $data instanceof Expenses ? $data->expense_date : $data->invoice_date;
        $comments = $data instanceof Expenses
            ? ($data->comment ?? __('dashboard.nothing'))
            : ($data->description ?? __('dashboard.nothing'));
        $amount = $data->amount;
        $item  = $data->invoice_type->name ?? __('dashboard.nothing') ;

        return [
            $this->rowNumber,
            $name,
            $date,
            $item,
            $amount,
            $comments,
        ];
    }
}
