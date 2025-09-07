<?php

namespace App\Http\Controllers\dashboard\teacher;

use App\Traits\FilterTrait;
use App\Models\TeacherLeave;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Exports\TeacherLeaveExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class TeacherLeaveController extends Controller
{
    use  FilterTrait;

    public function index(Request $request)
    {	
      	$nursery_id = auth('admin')->user()->nursery_id;
        $teacherLeaves = DB::table('teacher_leaves')
            ->join('teachers', 'teacher_leaves.teacher_id', '=', 'teachers.id')
            ->join('leaves', 'teacher_leaves.leave_id', '=', 'leaves.id')
            ->select('teachers.id as teacher_id','teachers.image as teacher_image', 'teachers.name as teacher_name'
            ,'leaves.id as leave_id','leaves.name as leave_name'
            ,'teacher_leaves.*')->where('teachers.nursery_id', $nursery_id)->paginate(10);

        return view('backend.attendanceAndleaves.teacherLeave', compact('teacherLeaves'));
    }

    // Section Approve with ajax
    public function approveLeave(Request $request) {
        $leaveIds = $request->id;
        $leaves = DB::table('teacher_leaves')->where('id', $leaveIds)->first();
        if($leaves) {
            DB::table('teacher_leaves')->where('id', $leaveIds)->update(['action' => 'Approved']);
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error']);

    }

    // Section Rejected with ajax
    public function rejectLeave(Request $request) {
        $leaveIds = $request->id;
        $leaves = DB::table('teacher_leaves')->where('id', $leaveIds)->first();
        if($leaves) {
            DB::table('teacher_leaves')->where('id', $leaveIds)->update(['action' => 'Rejected']);
            return response()->json(['status' => 'success']);
        }
        return response()->json(['status' => 'error']);
    }

    // Section Search with ajax
    public function filterSearch(Request $request) {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        if ($request->ajax()) {
            $req = $request->q;
            $output = $this->filterLeaveBySearch('teacher_leaves', $req , $nursery_id);
            return response()->json($output);
        }

        return view('backend.attendanceAndleaves.teacherLeave');
    }

    public function export()
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

       
        return Excel::download(new TeacherLeaveExport($nursery_id), 'TeacherLeave.xlsx');
    }
}
