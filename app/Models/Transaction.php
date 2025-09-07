<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'amount', 'reason', 'date', 'nursery_id'];

    public function model()
    {
        return $this->morphTo();
    }

    //=======## Delete transaction event handler to update the salary record
    protected static function boot()
    {
        parent::boot();

        static::deleting(function ($transaction) {
            self::handleTransactionDeletion($transaction);
        });
    }
	
  	
    private static function handleTransactionDeletion($transaction)
    {
        //=======## check if there are other transactions for the same day and the same model
        $otherTransactions = self::where('model_id', $transaction->model_id)
            ->where('model_type', $transaction->model_type)
            ->where('nursery_id', $transaction->nursery_id)
            ->whereDate('date', $transaction->date)
            ->where('id', '!=', $transaction->id)
            ->exists();
        

        
        $salary = Salary::where('model_id', $transaction->model_id)
            ->where('model_type', $transaction->model_type)
            ->where('nursery_id', $transaction->nursery_id)
            ->whereDate('month', $transaction->date)
            ->first();

            


        if ($salary) {
            if ($otherTransactions) {
                //=======## if there are other transactions, update the salary record
                if ($transaction->type == 'bonus') {
                    $salary->net_salary -= $transaction->amount;
                    $salary->bonus -= $transaction->amount;
                } elseif ($transaction->type == 'deduction') {
                    $salary->net_salary += $transaction->amount;
                    $salary->deductions -= $transaction->amount;
                }
                $salary->save();
            } else {
                //=======## if there are no other transactions, delete the salary record or set it bonus and deduction to zero. 
                if($salary->count() == 1){
                    $salary->net_salary = $salary->base_salary;
                    $salary->bonus = 0;
                    $salary->deductions = 0;
                    $salary->save();
                } else {
                    $salary->delete();
                }
                
            }
        }
    }

    
}
