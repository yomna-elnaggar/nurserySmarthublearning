<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Exchange;
use App\Models\Stock;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ExchangeExport;

class ExchangeController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access stock')) {

            $stocks = Stock::select('name','id','quantity','rest')->forNursery()->get();
            $exchanges = Exchange::with('stock')->forNursery()->paginate(9);
            return view('backend.exchange.index' ,compact('stocks','exchanges'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add stock')) {

            $nursery_id = Auth::guard('admin')->user()->nursery_id;

            $stock = Stock::findOrFail($request->stock_id);

            if ($request->quantity > $stock->rest) {
                return redirect()->back()->with('error', 'Not enough stock available.');
            }

            $exchange = Exchange::create([
                'quantity' => $request->quantity,
                'stock_id' => $request->stock_id,
                'date' => $request->date,
                'nursery_id' => $nursery_id,
                'exchange_by' => Auth::guard('admin')->user()->id,
            ]);

            // Update remaining stock
            $stock->rest -= $exchange->quantity;
            $stock->save();

            return redirect()->back()->with('success', 'Exchange created successfully.');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit stock')) {
            try {
                $exchange = Exchange::findOrFail($id);
                $oldStock = Stock::findOrFail($exchange->stock_id);


                $oldStock->rest += $exchange->quantity;
                $oldStock->save();

                $newStock = Stock::findOrFail($request->stock_id);

                if ($request->quantity > $newStock->rest) {
                    return redirect()->back()->with('error', 'Not enough stock available.');
                }

                // Update exchange record
                $exchange->update([
                    'stock_id' => $request->stock_id,
                    'quantity' => $request->quantity,
                    'date' => $request->date,
                ]);

                // Deduct new quantity from stock
                $newStock->rest -= $request->quantity;
                $newStock->save();

                return redirect()->back()->with('success', 'Exchange updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update exchange.');
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }



    public function destroy($id)
    {

        if ( Auth::guard('admin')->user()->can('delete stock')) {
            try {
                $exchange = Exchange::findOrFail($id);

                $stock = Stock::find($exchange->stock_id);
                if ($stock) {
                    $stock->rest += $exchange->quantity;
                    $stock->save();
                }

            $exchange->delete();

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

    public function filterSearch(Request $request)
    {
        $query = Exchange::forNursery();

        if ($request->has('stocks') && !empty($request->stocks)) {
            $query->where('stock_id', $request->stocks);
        }

        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('date', [$request->from_date, $request->to_date]);
        } elseif ($request->filled('from_date')) {
            $query->whereDate('date', '>=', $request->from_date);
        } elseif ($request->filled('to_date')) {
            $query->whereDate('date', '<=', $request->to_date);
        }

        $exchanges = $query->with('stock')->paginate(9);
        $stocks = Stock::forNursery()->get();

        $html = view('backend.exchange.partiale.tr', compact('exchanges', 'stocks'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }

    
    public function export()
    {
        return Excel::download(new ExchangeExport(), 'Exchange.xlsx');
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

        if (is_array($ids) && count($ids) > 0) {
            try {
                $exchanges = Exchange::whereIn('id', $ids)->get();

                foreach ($exchanges as $exchange) {
                    $stock = Stock::find($exchange->stock_id);
                    if ($stock) {
                        $stock->rest += $exchange->quantity;
                        $stock->save();
                    }

                    $exchange->delete();
                }

                return response()->json(['success' => 'Exchanges deleted successfully.']);
            } catch (\Exception $e) {
                return response()->json(['error' => 'Failed to delete exchanges.'], 500);
            }
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }


}
