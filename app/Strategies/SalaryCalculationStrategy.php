<?php 

namespace App\Strategies;

interface SalaryCalculationStrategy
{
    public function calculate(array $data): array;
}


