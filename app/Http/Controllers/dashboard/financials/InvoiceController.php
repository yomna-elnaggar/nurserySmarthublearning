<?php

namespace App\Http\Controllers\dashboard\financials;

use App\Models\Classroom;
use App\Models\KidInvoice;
use App\Models\InvoiceType;
use Illuminate\Http\Request;
use App\Exports\KidInvoiceExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class InvoiceController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access financial')) {
            $nursery_id = auth('admin')->user()->nursery_id;
            $invoices = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
                $q->where('nursery_id', $nursery_id);
            })->paginate(9);      
            $classrooms = Classroom::select('name','id')->where('nursery_id',$nursery_id)->active()->get();
            $invoiceTypes = InvoiceType::select('id','name')->get();
            return view('backend.financial.invoices' ,compact('invoices','classrooms','invoiceTypes'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add financial')) {

            $InvoiceData = [
                'amount' => $request->amount,
                'invoice_date' => $request->invoice_date,
                'description' => $request->description,
                'kid_id' => $request->kid_id,
                'invoice_type_id' => $request->invoice_type_id,
            ];

            KidInvoice::create($InvoiceData);
            
            return redirect()->back()->with('success', 'Invoice created successfully.');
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
                    'invoice_date' => 'nullable|date',
                    'description' => 'nullable|string|max:255',
                    'invoice_type_id' => 'nullable|exists:invoice_types,id',
                ]);

                $invoice = KidInvoice::findOrFail($id);

                $invoice->update([
                    'amount' => $request->amount,
                    'invoice_date' => $request->invoice_date,
                    'description' => $request->description,
                  
                    'invoice_type_id' => $request->invoice_type_id,
                ]);

                return redirect()->back()->with('success', 'Invoice updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update invoice.');
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy($id)
    {
        
        if ( Auth::guard('admin')->user()->can('delete financial')) {
            try {
                $KidInvoice = KidInvoice::findOrFail($id);
                $KidInvoice->delete();
    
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
    
    public function filterInvoices(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');

        $nursery_id = auth('admin')->user()->nursery_id;

        $invoices = KidInvoice::whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        });
    
        if (!empty($fromDate) && !empty($toDate)) {
            $invoices->whereBetween('invoice_date', [$fromDate, $toDate]);
        }
    
        $invoices = $invoices->get();
    
        $invoiceTypes = InvoiceType::select('id', 'name')->get();
    
        return response()->json(view('backend.financial.modals-invoice.search_invoice', compact('invoices','invoiceTypes'))->render());
    }

    public function search(Request $request)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $query = $request->input('q');
    
        $invoices = KidInvoice::whereHas('kid', function ($q) use ($nursery_id, $query) {
            $q->where('nursery_id', $nursery_id);
            if (!empty($query)) {
                $q->where('name', 'LIKE', "%{$query}%");
            }
        })->get();
    
        $invoiceTypes = InvoiceType::select('id', 'name')->get();
    
        return response()->json(view('backend.financial.modals-invoice.search_invoice', compact('invoices', 'invoiceTypes'))->render());
    }
    

    public function export() 
    {
        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new KidInvoiceExport(null, $nurseryId), 'all_kid_invoices.xlsx');
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');
    
            if (is_array($ids)) {
          
                KidInvoice::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Invoices deleted successfully.']);
        }
    
        return response()->json(['error' => 'Invalid request.'], 400);
    }
    


}
