<?php 

namespace App\Strategies;

use App\Models\Transaction;
use App\Models\Salary;

class RegularEmployeeSalaryStrategy implements SalaryCalculationStrategy
{
    public function calculate(array $data): array
    {
        $model = $data['model'];
        $month = $data['month'];
        $nursery_id = $data['nursery_id'];

        $baseSalary = $model->base_salary ?? 0;

        $dateFormatted = date('Y-m-d', strtotime($month));

        $previousSalary = Salary::where('model_id', $model->id)
            ->where('model_type', get_class($model))
            ->where('nursery_id', $nursery_id)
            ->whereDate('month', '<', $dateFormatted)
            ->orderBy('month', 'desc')
            ->first();

        $previousNetSalary = $previousSalary ? $previousSalary->net_salary : $baseSalary;

        $bonus = Transaction::where('model_id', $model->id)
            ->where('model_type', get_class($model))
            ->where('nursery_id', $nursery_id)
            ->where('type', 'bonus')
            ->whereDate('date', $dateFormatted)
            ->sum('amount');

        $deductions = Transaction::where('model_id', $model->id)
            ->where('model_type', get_class($model))
            ->where('nursery_id', $nursery_id)
            ->where('type', 'deduction')
            ->whereDate('date', $dateFormatted)
            ->sum('amount');

            $netSalary = $previousNetSalary + $bonus - $deductions;

            //===== Here Calculate the net salary based on the Employee base salary and other factors
            
            return [
                'net_salary' => $netSalary,
                'bonus' => $bonus,
                'deductions' => $deductions,
            ];
    }
}