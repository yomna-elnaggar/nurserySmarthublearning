<?php

namespace App\Http\Controllers\dashboard\kid;

use App\Models\Kid;
use App\Models\KidInvoice;
use App\Exports\KidsExport;
use App\Models\InvoiceType;
use Illuminate\Http\Request;
use App\Exports\KidInvoiceExport;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class KidInvoiceController extends Controller
{
    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
        // dd($request->all());
           

            $InvoiceData = [
                // 'name' => $request->name,
                'amount' => $request->amount,
                'invoice_date' => $request->invoice_date,
                'description' => $request->description,
                'kid_id' => $request->kid_id,
                'invoice_type_id' => $request->invoice_type_id,
            ];

        $invoice = KidInvoice::create($InvoiceData);
        $kidId = $request->input('kid_id');
        $kid = Kid::findOrFail($kidId);
        $invoiceTypes = InvoiceType::select('id','name')->get();

        $invoices = KidInvoice::where('kid_id', $kidId)->get();
        return response()->json(view('backend.center-management.students.search_invoice', compact('invoices','kid','invoiceTypes'))->render());

           
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function filterInvoices(Request $request)
    {
        $fromDate = $request->input('from_date');
        $toDate = $request->input('to_date');
        $kidId = $request->input('kid_id');
        $kid = Kid::findOrFail($kidId);
        $invoiceTypes = InvoiceType::select('id','name')->get();
        $query = KidInvoice::where('kid_id', $kidId);

        if (!empty($fromDate) && !empty($toDate)) {
            $query->whereBetween('invoice_date', [$fromDate, $toDate]);
        }

        $invoices = $query->get();

        if ($invoices->isEmpty()) {
            return response()->json([], 204); 
        }

        return response()->json(view('backend.center-management.students.search_invoice', compact('invoices','kid','invoiceTypes'))->render());
    }

    
    public function updateInvoice(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
            $invoice = KidInvoice::findOrFail($request->id);
    
            $invoice->update([
                'amount' => $request->amount,
                'invoice_date' => $request->invoice_date,
                'description' => $request->description,
                'invoice_type_id' => $request->invoice_type_id,
            ]);
    
            $activeTab = $request->input('active_tab', 'invoices');
            $kidId = $request->input('kid_id');
            $kid = Kid::findOrFail($kidId);
            $invoiceTypes = InvoiceType::select('id', 'name')->get();
    
            $invoices = KidInvoice::where('kid_id', $kidId)->get();
            
           return redirect()->back();
        } else {
            return response()->json(['success' => false, 'message' => 'Unauthorized action.'], 403);
        }
    }
    

    public function destroy($id)
    {
        
        if ( Auth::guard('admin')->user()->can('delete kid')) {
            try {
                $KidInvoice = KidInvoice::findOrFail($id);
                $KidInvoice->delete();
    
                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                toastr()->escapeHtml(false)->addError(trans('message.failed'));
    
                return redirect()->back();
            }
        }
        else {
                
            return abort(403, 'Unauthorized action.');
        }
        
    }

    public function export($kidId) 
    {

        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new KidInvoiceExport($kidId, $nurseryId), 'kid_invoices.xlsx');
    }

}
