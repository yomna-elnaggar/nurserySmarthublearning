<?php

namespace App\Http\Controllers\superAdminDashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\SuperPayment;
use App\Models\PaymentItems;

class PaymentController extends Controller
{
    public function index(){

         $payments =  SuperPayment::latest()->paginate(30);

        return view('backend.payments.index', compact('payments'));
    }
  
  
  	 public function show($id){
        $payment = SuperPayment::with('items')->findOrFail($id);
        $items = $payment->items;
        return view('backend.payments.show', compact('payment', 'items'));
    }
  
  	public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required',
        ]);

        $payment = SuperPayment::findOrFail($request->payment_id);

       $item = $payment->items()->create([
            'amount' => $request->amount,
            'note' => $request->note,
            'payment_method' => $request->payment_method,
            'date' => $request->payment_date,
        ]);
        $payment->update([
            'amount_paid' => $payment->amount_paid + $request->amount,
            'amount_remaining' => $payment->amount_remaining - $request->amount,
            'last_payment_date' => $request->payment_date,
        ]);
        return redirect()->route('payments.show', $payment->id)->with('success', 'Payment added successfully!');
    }

  	public function update(Request $request, $id)
    {
        $request->validate([
            'amount' => 'required',
        ]);

        $item = PaymentItems::findOrFail($id);
        $oldAmount = $item->amount;

        $item->update([
            'amount' => $request->amount,
            'payment_method' => $request->payment_method,
            'date' => $request->payment_date,
            'note' => $request->note,
        ]);

        $payment = $item->payment;
        $payment->update([
            'amount_paid' => $payment->amount_paid - $oldAmount + $request->amount,
            'amount_remaining' => $payment->amount_remaining + $oldAmount - $request->amount,
            'last_payment_date' => $request->payment_date,
        ]);

        return redirect()->route('payments.show', $payment->id)->with('success', 'تم تحديث الدفعة بنجاح!');
    }
  
  
    public function destroy($id)
    {
        $item = PaymentItems::findOrFail($id);
      
      	
        $payment = $item->payment;

        $payment->update([
            'amount_paid' => $payment->amount_paid - $item->amount,
            'amount_remaining' => $payment->amount_remaining + $item->amount,
        ]);

        $item->delete();

        return redirect()->route('payments.show', $payment->id)->with('success', 'تم حذف الدفعة بنجاح!');
    }
  
  	public function updatePayment(Request $request, $id){
      
       $request->validate([
            'amount_paid' => 'required',
        ]);
     
     
       $payment = SuperPayment::findOrFail($id);
     
      	$payment->update([
            'amount_paid' => $request->amount_paid ,
            'amount_remaining' => $payment->total_amount  - $request->amount_paid,
            'last_payment_date' => $request->last_payment_date,
        ]);
      
       $payment->items()?->delete(); 
      
          $payment->items()->create([
            'amount' => $request->amount_paid,  
            'date' => $request->last_payment_date,
            'note' => $request->note,
        ]);

      
        return redirect()->route('payments.index')->with('success', 'تم تحديث الدفعة بنجاح!');     
      
    }
  
  

  
  	
}
