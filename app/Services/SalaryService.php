<?php

namespace App\Services;

use App\Models\Admin;
use App\Models\Salary;
use App\Models\Transaction;
use App\Strategies\SalaryCalculationStrategy;
use Illuminate\Support\Facades\DB;

class SalaryService
{
    private SalaryCalculationStrategy $strategy;

    public function setStrategy(SalaryCalculationStrategy $strategy): void
    {
        $this->strategy = $strategy;
    }

    public function calculateSalary($model, $month, $nursery_id): void
    {
        //====== here Get the salary calculation result 

        $result = $this->strategy->calculate([
            'model' => $model,
            'month' => $month,
            'nursery_id' => $nursery_id,
        ]);

        //====== here Save the salary calculation result in the database

        Salary::updateOrCreate(
            [
                'model_id' => $model->id,
                'model_type' => get_class($model),
                'month' => $month,
                'nursery_id' => $nursery_id,
            ],
            [
                'base_salary' => $model->base_salary,
                'bonus' => $result['bonus'],
                'deductions' => $result['deductions'],
                'net_salary' => $result['net_salary'],
            ]
        );

        //====== here Recalculate the subsequent salaries
        $this->recalculateSubsequentSalaries($model, $month, $nursery_id);
    }

    protected function recalculateSubsequentSalaries($model, $month, $nursery_id): void
    {
        $subsequentSalaries = Salary::where('model_id', $model->id)
            ->where('model_type', get_class($model))
            ->where('nursery_id', $nursery_id)
            ->whereDate('month', '>', $month)
            ->orderBy('month', 'asc')
            ->get();

        foreach ($subsequentSalaries as $salary) {
            $result = $this->strategy->calculate([
                'model' => $model,
                'month' => $salary->month,
                'nursery_id' => $nursery_id,
            ]);

            $salary->update([
                'bonus' => $result['bonus'],
                'deductions' => $result['deductions'],
                'net_salary' => $result['net_salary'],
            ]);
        }
    }

}
