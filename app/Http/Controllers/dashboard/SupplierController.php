<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class SupplierController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access supplier')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $suppliers = Supplier::where('nursery_id', $nursery_id)->paginate(30);
            return view('backend.supplier.index', compact('suppliers'));
        } else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add supplier')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
            ]);
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $supplier = new Supplier();
            $supplier->name = $request->name;
            $supplier->phone = $request->phone;
            $supplier->address = $request->address;
            $supplier->nursery_id = $nursery_id;
            $supplier->save();

            return redirect()->back()->with('success', 'supplier member added successfully!');
        } else {

            return abort(403, 'Unauthorized action.');
        }
    }


    public function update(Request $request,$id)
    {
        if (Auth::guard('admin')->user()->can('edit supplier')) {
            $request->validate([

                'name' => 'required|string|max:255',
                'phone' => 'required|string|max:15',
            ]);

            $supplier = Supplier::findOrFail($id);
            $supplier->name = $request->name;
            $supplier->phone = $request->phone;
            $supplier->address = $request->address;
            $supplier->save();

            return redirect()->route('supplier.index')->with('success', 'supplier member updated successfully!');
        } else {

            return abort(403, 'Unauthorized action.');
        }
    }


    public function destroy(Request $request,$id)
    {
        if (Auth::guard('admin')->user()->can('delete supplier')) {

            $supplier = Supplier::findOrFail($id);
            $supplier->delete();

            return redirect()->back()->with('success', 'supplier member deleted successfully!');
        } else {

            return abort(403, 'Unauthorized action.');
        }
    }
    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

        if (is_array($ids)) {
            $ids = array_filter($ids, function($id) {
                return $id != 1;
            });

            // Proceed with deletion if there are remaining ids
            if (!empty($ids)) {
                Supplier::whereIn('id', $ids)->delete();
                return response()->json(['success' => 'Invoices deleted successfully.']);
            }

            return response()->json(['error' => 'No valid invoices to delete.'], 400);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }

}
