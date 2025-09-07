<?php

namespace App\Listeners;

use App\Events\TransactionUpdated;
use App\Services\SalaryService;
use App\Strategies\RegularEmployeeSalaryStrategy;
use App\Strategies\TeacherSalaryStrategy;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class UpdateSalaryListener
{

    protected $salaryService;

    public function __construct(SalaryService $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    public function handle(TransactionUpdated $event): void
    {
        $transaction = $event->transaction;
        $model = $transaction->model;
        $month = date('Y-m-d', strtotime($transaction->date));
        $nursery_id = $transaction->nursery_id;

        if ($model instanceof \App\Models\Teacher) {
            $this->salaryService->setStrategy(new TeacherSalaryStrategy());
        } elseif ($model instanceof \App\Models\Admin) {
            $this->salaryService->setStrategy(new RegularEmployeeSalaryStrategy());
        }

        $this->salaryService->calculateSalary($model, $month, $nursery_id);
    }

    // protected $salaryService;
    // /**
    //  * Create the event listener.
    //  */
    // public function __construct(SalaryService $salaryService)
    // {
    //     $this->salaryService = $salaryService;
    // }
    

    // /**
    //  * Handle the event.
    //  */
    // public function handle(TransactionUpdated $event) : void
    // {
    //     $transaction = $event->transaction;

    //     // تحديد تاريخ المعاملة
    //     $month = date('Y-m-d', strtotime($transaction->date));
    //     $nursery_id = $transaction->nursery_id;

    //     // استدعاء SalaryService لحساب الراتب
    //     $this->salaryService->calculateSalary($transaction->model_id, $transaction->model_type, $month, $nursery_id);
    // }
}
