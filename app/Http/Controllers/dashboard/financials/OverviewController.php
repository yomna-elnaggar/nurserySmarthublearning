<?php

namespace App\Http\Controllers\dashboard\financials;

use App\Models\Expenses;
use App\Models\KidInvoice;
use App\Models\InvoiceType;
use Illuminate\Http\Request;
use App\Exports\OverviewExport;
use App\Http\Controllers\Controller;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Stock;

class OverviewController extends Controller
{
    public function index()
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        
        // Fetch latest expenses and invoices
        $expenses = Expenses::where('nursery_id', $nursery_id)
            ->latest()
            ->take(2)
            ->get();

        $invoices = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->latest()
        ->take(2)
        ->get();

        $combinedData = $expenses->concat($invoices);
        $invoiceTypes = InvoiceType::select('id', 'name')->get();

        // Calculate total revenue and expenses
        $Revenue1 = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Revenue');
        })
        ->sum('amount');

        $expenses1 = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        })
        ->whereHas('invoice_type', function ($q) {
            $q->where('name', 'Expenses');
        })
        ->sum('amount');


        $expenses2 = Expenses::where('nursery_id', $nursery_id)->sum('amount');
      
      	$expenses3 = Stock::where('nursery_id', $nursery_id)->sum('price');
      

        $Revenue = $Revenue1 ;
     
        $Expenses = $expenses1 + $expenses2 + $expenses3 ;
      // dd($Expenses);
        $Income = $Revenue - $Expenses;

        // Get monthly income data for the current year (January to December)
        $monthlyIncome = [];
        $startDate = now()->startOfYear(); // Start of the current year (January 1)
        $endDate = now()->endOfYear(); // End of the current year (December 31)

        // Initialize monthly income array with zeroes for each month of the current year
        $period = \Carbon\CarbonPeriod::create($startDate, '1 month', $endDate);
        foreach ($period as $date) {
            $month = $date->format('Y-m');
            $monthlyIncome[$month] = 0; // Initialize each month to 0
        }

        // Loop through each month to calculate income
        foreach ($period as $date) {
            $month = $date->format('Y-m');
            $revenue1 = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
                $q->where('nursery_id', $nursery_id);
            })
            ->whereHas('invoice_type', function ($q) {
                $q->where('name', 'Revenue');
            })
            ->whereMonth('invoice_date', $date->month)
            ->sum('amount');

           /* $revenue2 = Expenses::where('nursery_id', $nursery_id)
                ->whereHas('invoice_type', function ($q) {
                    $q->where('name', 'Revenue');
                })
                ->whereMonth('expense_date', $date->month)
                ->sum('amount');*/

            // Sum and store the monthly income
            $monthlyIncome[$month] = $revenue1 ;
        }

        return view('backend.financial.index', compact('combinedData', 'invoiceTypes', 'Revenue', 'Expenses', 'Income', 'monthlyIncome'));
    }


    public function export()
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return Excel::download(new OverviewExport($nursery_id), 'Overview.xlsx');
    }

    public function filterOverview(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $nursery_id = auth('admin')->user()->nursery_id;

        $expensesQuery = Expenses::where('nursery_id', $nursery_id);
        $invoicesQuery = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        });

        if (!empty($fromDate) && !empty($toDate)) {
            $expensesQuery->whereBetween('expense_date', [$fromDate, $toDate]);
            $invoicesQuery->whereBetween('invoice_date', [$fromDate, $toDate]);
        }

    
        $Revenue1 = $invoicesQuery->clone()
            ->whereHas('invoice_type', function ($q) {
                $q->where('name', 'Revenue');
            })
            ->sum('amount');

        $expenses1 = $invoicesQuery->clone()
            ->whereHas('invoice_type', function ($q) {
                $q->where('name', 'Expenses');
            })
            ->sum('amount');

        
        $Revenue2 = $expensesQuery->clone()
            ->whereHas('invoice_type', function ($q) {
                $q->where('name', 'Revenue');
            })
            ->sum('amount');

        $expenses2 = $expensesQuery->clone()
            ->whereHas('invoice_type', function ($q) {
                $q->where('name', 'Expenses');
            })
            ->sum('amount');

      $expenses3 = Stock::where('nursery_id', $nursery_id)->sum('price');
      
       
        $Revenue = $Revenue1 + $Revenue2;
        $Expenses = $expenses1 + $expenses2 + $expenses3 ;

        $Income = $Revenue - $Expenses;

        $expenses = $expensesQuery->get();
        $invoices = $invoicesQuery->get();
        $combinedData = $expenses->concat($invoices);

        $invoiceTypes = InvoiceType::select('id', 'name')->get();

        $combinedDataHtml = view('backend.financial.search_result', compact('combinedData', 'invoiceTypes'))->render();
        $countHtml = view('backend.financial.rowSearch', compact('Revenue', 'Expenses', 'Income'))->render();

        return response()->json([
            'combinedData' => $combinedDataHtml,
            'count' => $countHtml,
        ]);
    }


}
