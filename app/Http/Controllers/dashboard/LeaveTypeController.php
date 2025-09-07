<?php
namespace App\Http\Controllers\dashboard;

use App\Models\Leave;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LeaveTypeController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access leave')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $leaves = Leave::where('nursery_id', $nursery_id)->paginate(30);
            return view('backend.leaves.leaves', compact('leaves'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add leave')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|string',
            ]);

            Leave::create([
                'name' => $request->name,
                'type' => $request->type,
                'nursery_id' => Auth::guard('admin')->user()->nursery_id,
            ]);

            return redirect()->route('leaveType.index')->with('success', trans('columns.addleavesType'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit leave')) {
            $request->validate([
                'name' => 'required|string|max:255',
                'type' => 'required|string',
            ]);

            $leave = Leave::findOrFail($id);
            $leave->update([
                'name' => $request->name,
                'type' => $request->type,
            ]);

            return redirect()->route('leaveType.index')->with('success', trans('columns.editleavesType'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete leave')) {
            $leave = Leave::findOrFail($id);
            $leave->delete();

            return redirect()->route('leaveType.index')->with('success', trans('home_dashboard.Delete'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');
    
            if (is_array($ids)) {
          
                Leave::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Leave deleted successfully.']);
        }
    
        return response()->json(['error' => 'Invalid request.'], 400);
    }
}
