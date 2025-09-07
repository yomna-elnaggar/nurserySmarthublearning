<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KidInvoice extends Model
{
    use HasFactory;
    protected $guarded = [];
    protected $table = 'kids_invoices';

    public function kid(){
        return $this->belongsTo(Kid::class,'kid_id');
    }
    public function invoice_type(){
        return $this->belongsTo(InvoiceType::class,'invoice_type_id');
    }

}

