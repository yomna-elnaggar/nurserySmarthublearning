<?php

namespace App\Http\Controllers\dashboard;

use App\Exports\StockExport;
use App\Http\Controllers\Controller;
use App\Models\Stock;
use App\Models\StockFile;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class StockController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access stock')) {

            $stocks = Stock::with('supplier')->forNursery()->paginate(9);
            $suppliers = Supplier::select('name','id')->forNursery()->get();
            return view('backend.stock.index' ,compact('stocks','suppliers'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add stock')) {

            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $stockData = [
                'name' => $request->name ,
                'quantity' => $request->quantity,
              	'rest' => $request->quantity,
                'price'=> $request->price,
                'date'=> $request->date,
                'nursery_id' =>   $nursery_id,
                'supplier_id' => $request->supplier_id ,
            ];

            $row = Stock::create($stockData);
          
          if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('upload/stock/'), $file_name);
                    $save_url = 'upload/stock/' . $file_name;
                    $row->files()->create([
                        'name' => $save_url ,
                    ]);
                }
            }


            return redirect()->back()->with('success', 'stock created successfully.');
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

        public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit stock')) {
            try {


                $stock = Stock::findOrFail($id);

                $stock->update([
                    'name' => $request->name ,
                    'quantity' => $request->quantity,
                    'price'=> $request->price,
                    'date'=> $request->date,
                    'supplier_id' => $request->supplier_id ,
                ]);
              
               	$stock->rest += ($request->quantity - $old_quantity);
            	$stock->save();

              
              if ($request->hasFile('files')) {
                    foreach ($request->file('files') as $file) {
                        $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('upload/stock/'), $file_name);
                        $save_url = 'upload/stock/' . $file_name;
                        $stock->files()->create([
                            'name' => $save_url ,
                        ]);
                    }
                }
                return redirect()->back()->with('success', 'stock updated successfully.');
            } catch (\Exception $e) {
                return redirect()->back()->with('error', 'Failed to update stock.');
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy($id)
    {

        if ( Auth::guard('admin')->user()->can('delete stock')) {
            try {
                $Stock = Stock::findOrFail($id);
                $Stock->delete();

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
        $search = $request->q;
        $supplierId = $request->suppliers; 

        $query = Stock::forNursery();

        if ($search) {
            $query->where('name', 'LIKE', '%' . $search . '%');
        }

        if (!empty($supplierId)) { 
            $query->where('supplier_id', $supplierId); 
        }

        $stocks = $query->with('supplier')->get();
      	$suppliers = Supplier::select('name', 'id')->forNursery()->get();

        $html = view('backend.stock.partiale.tr', compact('stocks','suppliers'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }



    
    public function export()
    {
        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new StockExport(), 'stock.xlsx');
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

            if (is_array($ids)) {

                Stock::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'stocks deleted successfully.']);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }

  	public function files($id)
    {
          $stock = Stock::findOrFail($id);
          $files = $stock->files;

          return view('backend.stock.partiale.files', compact('files'));
     }

      public function deleteFile($id)
      {
          $file = StockFile::findOrFail($id);

        if (file_exists(public_path($file->name))) {
              unlink(public_path($file->name));
          }
          $file->delete();

          toastr()->closeButton()->addSuccess(trans('dashboard.Media deleted successfully.'));
          return redirect()->back();

      }
}
