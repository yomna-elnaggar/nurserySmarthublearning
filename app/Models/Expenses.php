<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expenses extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function employee(){
        return $this->belongsTo(Admin::class,'employee_id');
    }

    public function teacher(){
        return $this->belongsTo(Teacher::class,'teacher_id');
    }

    public function invoice_type(){
        return $this->belongsTo(InvoiceType::class,'invoice_type_id');
    }

    public function files(){
        return $this->hasMany(ExpenseFile::class,'expense_id');
    }

}

