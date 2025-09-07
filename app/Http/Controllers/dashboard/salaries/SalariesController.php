<?php

namespace App\Http\Controllers\dashboard\salaries;

use App\Exports\SalaryExport;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Salary;
use App\Models\Teacher;
use App\Traits\FilterTrait;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Maatwebsite\Excel\Facades\Excel;

class SalariesController extends Controller
{
    use FilterTrait;


    public function index()
    {
        $nursery_id = auth('admin')->user()->nursery_id;

        $employees = Admin::where('nursery_id', $nursery_id)->where('is_owner', 0)->get();

        $salaries = Salary::with('model')->where('nursery_id', $nursery_id)->get();

        $teachers = Teacher::where('nursery_id', $nursery_id)->get();

        return view('backend.financial.salaries.index', compact('salaries', 'employees', 'teachers'));
    }

    public function destroy($id)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $salaries = Salary::where('nursery_id', $nursery_id)->find($id);

        if (!$salaries) {
            return redirect()->back()->with('error', 'not found name!');
        }

        $salaries->delete();

        toastr()->closeButton()->addSuccess(trans('message.success'));
        return redirect()->back();
    }

    public function filterMonth(Request $request)
    {

        $output = '';

        $nursery_id = auth('admin')->user()->nursery_id;

        if ($request->ajax()) {

            $month = $request->month;

            $output = $this->filterSalaryBySearch($month, $nursery_id);

            return response()->json($output);
        }

        return view('backend.financial.salaries.index');
    }

    public function export()
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return Excel::download(new SalaryExport($nursery_id), 'salaries.xlsx');
    }
}
