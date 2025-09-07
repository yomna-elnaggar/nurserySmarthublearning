<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Salary extends Model
{
    use HasFactory;

    protected $fillable = ['model_id', 'model_type','month', 'base_salary', 'bonus', 'deductions', 'net_salary', 'nursery_id'];

    // العلاقة polymorphic
    public function model()
    {
        return $this->morphTo();
    }
}
