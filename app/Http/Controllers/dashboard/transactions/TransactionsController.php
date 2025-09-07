<?php

namespace App\Http\Controllers\dashboard\transactions;

use App\Events\TransactionUpdated;
use App\Exports\TransactionExport;
use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Teacher;
use App\Models\Transaction;
use App\Services\SalaryService;
use App\Traits\FilterTrait;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class TransactionsController extends Controller
{
    use FilterTrait;

    // protected $salaryService;

    // public function __construct(SalaryService $salaryService)
    // {
    //     $this->salaryService = $salaryService;
    // }

    

    public function index()
    {
        $nursery_id = auth('admin')->user()->nursery_id;

        $transactions = Transaction::with('model')->where('nursery_id', $nursery_id)->latest()->paginate(10);

        $admins = Admin::where('nursery_id', $nursery_id)->where('is_owner', 0)->get();

        $teachers = Teacher::where('nursery_id', $nursery_id)->get();

        return view('backend.financial.transactions.index', compact('transactions', 'admins', 'teachers'));
    }

    public function filterName(Request $request) {
        $nursery_id = auth('admin')->user()->nursery_id;
        if ($request->ajax()) {
            $name = $request->q;
            $output = $this->filterTransactionBySearch($name, $nursery_id);
            
            return response()->json($output);
        }
        
        return view('backend.financial.transactions.index');

    }

    public function filterType(Request $request) {
        $nursery_id = auth('admin')->user()->nursery_id;
        if ($request->ajax()) {
            $status = $request->status;
            
            $output = $this->filterTransactionByType($status, $nursery_id);
            
            return response()->json($output);
        }
        
        return view('backend.financial.transactions.index');

    }


    public function store(Request $request)
    {
        // dd($request->all());
        $validate = Validator::make($request->all(), [
            'select_type_staff' => 'required|in:teacher,employee',
            'amount' => 'required|numeric',
            'type' => 'required|in:bonus,deduction',
            'tran_date' => 'required|date',
            'reason' => 'nullable|string',
        ]);

        if ($validate->fails()) {

            return redirect()->back()->withErrors($validate)->withInput();
        }

        if ($request->select_type_staff === 'teacher') {
            $model = Teacher::find($request->teacher_id);
        } else {
            $model = Admin::find($request->employee_id);
        }

        if (!$model) {
            return redirect()->back()->with('error', 'Not found name!');
        }



        $nursery_id = auth('admin')->user()->nursery_id;

        $transaction = $model->transactions()->create([
            'type' => $request->type,
            'amount' => $request->amount,
            'reason' => $request->reason,
            'date' => $request->tran_date,
            'nursery_id' => $nursery_id,
        ]);

        
        event(new TransactionUpdated($transaction));
        // dd($test);
        toastr()->closeButton()->addSuccess(trans('message.success'));

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {

        // dd($request->all());

        $validate = Validator::make($request->all(), [
            'select_type_staff' => 'required|in:teacher,employee',
            'amount' => 'required|numeric',
            'type' => 'required|in:bonus,deduction',
            'tran_date' => 'required|date',
            'reason' => 'nullable|string',
            'teacher_id' => 'nullable|required_if:select_type_staff,teacher|exists:teachers,id',
            'employee_id' => 'nullable|required_if:select_type_staff,employee|exists:admins,id',
        ]);

        if ($validate->fails()) {
            return redirect()->back()->withErrors($validate)->withInput();
        }


        $transaction = Transaction::where('id', $id)
            ->where('nursery_id', auth()->user()->nursery_id)
            ->first();

        if (!$transaction) {
            return redirect()->back()->with('error', 'المعاملة غير موجودة أو لا تمتلك صلاحية التعديل عليها!');
        }


        if ($request->select_type_staff === 'teacher') {
            $modelType = 'App\Models\Teacher';
            $modelId = $request->teacher_id;
        } else {
            $modelType = 'App\Models\Admin';
            $modelId = $request->employee_id;
        }


        $transaction->model_id = $modelId;
        $transaction->model_type = $modelType;
        $transaction->type = $request->type;
        $transaction->amount = $request->amount;
        $transaction->reason = $request->reason;
        $transaction->date = $request->tran_date;


        $transaction->update();

        event(new TransactionUpdated($transaction));

        toastr()->closeButton()->addSuccess(trans('message.success'));
        return redirect()->back();
    }

    public function destroy($id)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $transaction = Transaction::where('nursery_id', $nursery_id)->find($id);

        if (!$transaction) {
            return redirect()->back()->with('error', 'المعاملة غير موجودة!');
        }

        $transaction->delete();

        toastr()->closeButton()->addSuccess(trans('message.success'));
        return redirect()->back();
    }

    public function export()
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        return Excel::download(new TransactionExport($nursery_id), 'trasactions.xlsx');
    }
}
