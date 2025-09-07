<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class TransactionExport implements FromCollection, WithHeadings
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
        


        return Transaction::with('model')->where('nursery_id', $this->nursery_id)->get()->map(function ($transaction) {
            return [
                'Name'          => $transaction->model->name ?? 'N/A',
                'Type'          => $transaction->type,
                'Amount'        => $transaction->amount,
                'Reason'        => $transaction->reason ?? 'N/A',
                'Date'          => $transaction->date,
            ];
        });
    }

    public function headings(): array
    {
        return [
            __('columns.name'),
            __('Type'),
            __('Amount'),
            __('Reason'),
            __('Date'),
        ];
    }
}
