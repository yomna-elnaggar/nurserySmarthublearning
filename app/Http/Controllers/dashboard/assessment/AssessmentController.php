<?php

namespace App\Http\Controllers\dashboard\assessment;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Classroom;
use App\Models\Kid;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Exports\AssessmentsExport;
use Maatwebsite\Excel\Facades\Excel;

class AssessmentController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access assessments')) {
            $nursery_id = auth('admin')->user()->nursery_id;
            $classrooms = Classroom::select('id','name')->where('nursery_id',$nursery_id)->active()->get();

            return view('backend.assessments.index' , compact('classrooms'));
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function cereate(){

    }
    public function show(Request $request,$id) {
        $nursery_id = auth('admin')->user()->nursery_id;

        // Validate classroom belongs to nursery
        $classroom = Classroom::where('id', $id)
            ->where('nursery_id', $nursery_id)
            ->firstOrFail();

        $kidsIds = $classroom->kids->pluck('id');
        $query = Assessment::whereIn('kid_id', $kidsIds);

        // Apply filters
        if (request()->has('month') && request('month')) {
            $query->whereMonth('date', request('month'));
        }

        if (request()->has('year') && request('year')) {
            $query->whereYear('date', request('year'));
        }

        // Pagination
        $assessments = $query->paginate(12);

        return view('backend.assessments.student_assessment', compact('assessments', 'classroom'));
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');

        if (empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No assessments selected.']);
        }

        Assessment::whereIn('id', $ids)->delete();

        return response()->json(['success' => true, 'message' => 'Assessments deleted successfully.']);
    }

    public function bulkCancel(Request $request)
    {
        $ids = $request->input('ids');

        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No assessments selected.']);
        }

        Assessment::whereIn('id', $ids)->update(['share_with_parent' => false]);

        return response()->json(['success' => true, 'message' => 'Sharing canceled for selected assessments.']);
    }
  
    public function bulkSendToParent(Request $request)
    {
        $ids = $request->input('ids');
      	
      
        if (!is_array($ids) || empty($ids)) {
            return response()->json(['success' => false, 'message' => 'No assessments selected.']);
        }

        Assessment::whereIn('id', $ids)->update(['share_with_parent' => true]);

        return response()->json(['success' => true, 'message' => 'Assessments sent to parents successfully.']);
    }




    public function details($id) {
        $assessment = Assessment::findOrFail($id);
      	$assessment->images = json_decode($assessment->images, true);
      	$assessment->categories = json_decode($assessment->categories, true);

        return view('backend.assessments.details' ,compact('assessment' ));
    }


    public function exportAssessments(Request $request)
    {
        $classroom_id = $request->input('classroom');
        $month = $request->input('month');
        $year = $request->input('year');
        $nursery_id = auth('admin')->user()->nursery_id;
        $classroom = Classroom::where('id', $classroom_id)
            ->where('nursery_id', $nursery_id)
            ->firstOrFail();

        $kidsIds = $classroom->kids->pluck('id');
        return Excel::download(
            new AssessmentsExport($kidsIds, $month, $year),
            'assessments.csv'
        );
    }






}
