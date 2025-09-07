<?php

namespace App\Exports;

use App\Models\Stock;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StockExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
  
    /**
     * Constructor to accept nursery_id.
     *
     * @param int|null $nurseryId
     */
 

    /**
     * Retrieve stocks based on nursery_id.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Stock::forNursery()->with('supplier')->get();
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
            __('columns.name'),
            __('columns.quantity'),
            __('columns.price'),
            __('columns.supplier'),
            __('columns.date'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\Stock  $stock
     * @return array
     */
    public function map($stock): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $stock->name,
            $stock->quantity,
            $stock->price,
            $stock->supplier->name ?? __('dashboard.nothing'),
            $stock->date,
        ];
    }
}
