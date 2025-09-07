<?php
namespace App\Exports;

use App\Models\Expenses;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExpensesExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;

    /**
     * Constructor to accept kid_id and nursery_id.
     *
     * @param int|null $nurseryId
     */
    public function __construct($nurseryId = null)
    {
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve all or specific kid's invoices based on kid_id and nursery_id.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Expenses::where('nursery_id', $this->nurseryId)->get();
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
     * @param  \App\Models\Expenses  $expenses
     * @return array
     */
    public function map($expenses): array
    {
        $expensesName = $expenses->name ?? $expenses->employee->name ?? $expenses->teacher->name ?? '-';
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $expensesName,
            $expenses->expense_date,
            $expenses->invoice_type->name ?? __('dashboard.nothing'),
            $expenses->amount,
            $expenses->comment,
        ];
    }
}
