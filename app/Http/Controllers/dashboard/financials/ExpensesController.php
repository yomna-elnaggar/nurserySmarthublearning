<?php

namespace App\Http\Controllers\dashboard\financials;

use App\Models\Admin;
use App\Models\Teacher;
use App\Models\Expenses;
use App\Models\InvoiceType;
use Illuminate\Http\Request;
use App\Exports\ExpensesExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\ExpenseFile;

class ExpensesController extends Controller
{

    public function index()
    {
        if (Auth::guard('admin')->user()->can('access financial')) {
            $nursery_id = auth('admin')->user()->nursery_id;
            $expenses = Expenses::where('nursery_id', $nursery_id)->paginate(9);
            $invoiceTypes = InvoiceType::select('id','name')->get();
          	$teachers = Teacher::select('name','id')->where('nursery_id',$nursery_id)->get();
            $employees = Admin::select('name','id')->where('nursery_id',$nursery_id)->get();
            return view('backend.financial.expenses',compact('invoiceTypes','expenses','teachers','employees') );
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add financial')) {

           //dd($request->all());

            $nursery_id = auth('admin')->user()->nursery_id;
           $row =  Expenses::create([
            'name' => $request->name ,
            'expense_date' => $request-> expense_date ,
            'amount' => $request-> amount ,
            'comment' => $request-> comment ,
            'employee_id'=> $request-> employee_id ,
            'teacher_id'=> $request-> teacher_id ,
            'nursery_id'=> $nursery_id ,
            'invoice_type_id' => $request->invoice_type_id,
            ]);

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('upload/expense/'), $file_name);
                    $save_url = 'upload/expense/' . $file_name;
                    $row->files()->create([
                        'name' => $save_url ,
                    ]);
                }
            }

            return redirect()->back()->with('success', 'Expenses created successfully.');

        } else {
            return abort(403, 'Unauthorized action.');
    }
    }

    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit financial')) {
            try {
                $request->validate([
                    'amount' => 'required',
                    'expense_date' => 'nullable|date',
                    'comment' => 'nullable|string|max:255',
                    'invoice_type_id' => 'nullable|exists:invoice_types,id',
                ]);

                $Expenses = Expenses::findOrFail($id);

                $Expenses->update([
                    'name' => $request->name ,
                    'amount' => $request->amount,
                    'expense_date' => $request->expense_date,
                    'comment' => $request->comment,
                    'invoice_type_id' => $request->invoice_type_id,
                ]);

             // dd($request->file('files'));

                if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('upload/expense/'), $file_name);
                        $save_url = 'upload/expense/' . $file_name;
                        $Expenses->files()->create([
                            'name' => $save_url ,
                        ]);
                    }
                }

                return redirect()->back()->with('success', 'Expenses updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update Expenses.');
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }

    }

    public function destroy($id)
    {
        if ( Auth::guard('admin')->user()->can('delete financial')) {
            try {
                $Expenses = Expenses::findOrFail($id);
                $Expenses->delete();

                toastr()->closeButton()->addSuccess(trans('message.delete'));

                return redirect()->back();
            } catch (\Exception $e) {
                toastr()->escapeHtml(false)->addError(trans('message.failed'));

                return redirect()->back();
            }
        }
        else {

            return abort(403, 'Unauthorized action.');
        }

    }
    public function export()
    {
        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new ExpensesExport($nurseryId), 'Expenses.xlsx');
    }

    public function filterExpenses(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $nursery_id = auth('admin')->user()->nursery_id;

        $expenses = Expenses::where('nursery_id', $nursery_id);


        if (!empty($fromDate) && !empty($toDate)) {
            $expenses->whereBetween('expense_date', [$fromDate, $toDate]);
        }

        $expenses = $expenses->get();

        $invoiceTypes = InvoiceType::select('id', 'name')->get();

        return response()->json(view('backend.financial.modals-expenses.search_expense', compact('expenses','invoiceTypes'))->render());
    }

    public function search(Request $request)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $query = $request->input('q');


        $expenses = Expenses::where('nursery_id', $nursery_id)
            ->where(function ($q) use ($query) {
                if (!empty($query)) {
                    $q->where('name', 'LIKE', "%{$query}%")
                        ->orWhereHas('employee', function ($q) use ($query) {
                            $q->where('name', 'LIKE', "%{$query}%");
                        })
                        ->orWhereHas('teacher', function ($q) use ($query) {
                            $q->where('name', 'LIKE', "%{$query}%");
                        });
                }
            })->get();

        $invoiceTypes = InvoiceType::select('id', 'name')->get();

        return response()->json(view('backend.financial.modals-expenses.search_expense', compact('expenses','invoiceTypes'))->render());
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

            if (is_array($ids)) {

                Expenses::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Invoices deleted successfully.']);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }
  
  
  	public function files($id)
    {
        $expense = Expenses::findOrFail($id);
        $files = $expense->files;

        return view('backend.financial.modals-expenses.files', compact('files'));
    }
  
    public function deleteFile($id)
    {
        $file = ExpenseFile::findOrFail($id);

      if (file_exists(public_path($file->name))) {
            unlink(public_path($file->name));
        }
        $file->delete();

        toastr()->closeButton()->addSuccess(trans('dashboard.Media deleted successfully.'));
        return redirect()->back();

    }


}
