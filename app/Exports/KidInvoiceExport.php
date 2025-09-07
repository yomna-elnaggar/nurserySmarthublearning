<?php
namespace App\Exports;

use App\Models\KidInvoice;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class KidInvoiceExport implements FromCollection, WithHeadings, WithMapping
{
    private $rowNumber = 0;
    private $kidId;
    private $nurseryId;

    /**
     * Constructor to accept kid_id and nursery_id.
     *
     * @param int|null $kidId
     * @param int|null $nurseryId
     */
    public function __construct($kidId = null, $nurseryId = null)
    {
        $this->kidId = $kidId;
        $this->nurseryId = $nurseryId;
    }

    /**
     * Retrieve all or specific kid's invoices based on kid_id and nursery_id.
     *
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $query = KidInvoice::query();

        if ($this->kidId) {
            $query->where('kid_id', $this->kidId);
        }

        if ($this->nurseryId) {
            $query->whereHas('kid', function ($q) {
                $q->where('nursery_id', $this->nurseryId);
            });
        }

        return $query->get();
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
     * @param  \App\Models\KidInvoice  $kidInvoice
     * @return array
     */
    public function map($kidInvoice): array
    {
        $kidName = $kidInvoice->kid->name;
        $this->rowNumber++;

        return [
            $this->rowNumber,
            $kidName,
            $kidInvoice->invoice_date,
            $kidInvoice->invoice_type->name ?? __('dashboard.nothing'),
            $kidInvoice->amount,
            $kidInvoice->description,
        ];
    }
}
