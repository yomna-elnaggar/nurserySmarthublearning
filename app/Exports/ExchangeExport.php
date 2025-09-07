<?php

namespace App\Exports;

use App\Models\Exchange;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class ExchangeExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $nurseryId;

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
     * Retrieve stocks based on nursery_id.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Exchange::forNursery()->with('stock','exchangedBy')->get();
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
            __('sidebar.stock'),
            __('columns.quantity'),
            __('columns.exchange_by'),
            __('columns.date'),
        ];
    }

    /**
     * Map the data for each row.
     *
     * @param  \App\Models\Stock  $stock
     * @return array
     */
    public function map($exchange): array
    {
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $exchange->stock?->name ??  __('dashboard.nothing'),
            $exchange->quantity,
            $exchange->exchangedBy?->name ??  __('dashboard.nothing'),
            $exchange->date,
        ];
    }
}
