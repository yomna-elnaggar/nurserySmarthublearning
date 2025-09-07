<?php

namespace App\Http\Controllers\dashboard\report;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Report;
use App\Models\Teacher;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Exports\ReportExport;
use App\Models\KidAttendance;
use App\Models\TeacherAttendance;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access report')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $now = Carbon::now()->toDateString();

            $reports = Report::whereHas('kid', function ($q) use ($nursery_id) {
                $q->where('nursery_id', $nursery_id);
            })->whereDate('created_at', $now)->paginate(9);

            $classrooms = Classroom::select('name', 'id')->where('nursery_id', $nursery_id)->get();

            $teachers = Teacher::where('nursery_id', $nursery_id)->count();
            $kids = Kid::where('nursery_id', $nursery_id)->count();

            $kidAttendanceCount = KidAttendance::whereDate('date', $now)->where('type','Present')
                ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
                ->count();

            $teacherAttendanceCount = TeacherAttendance::whereDate('date', $now)->where('type','Present')
                ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
                ->count();

            foreach ($reports as $report) {
                $report->food_management = json_decode($report->food_management);
            }

            return view('backend.reports.index', compact('reports', 'classrooms', 'now', 'teachers', 'kids', 'kidAttendanceCount', 'teacherAttendanceCount'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function search(Request $request)
    { 
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $query = $request->input('q');
        $date = $request->input('date');
    
        $reports = Report::whereHas('kid', function ($q) use ($query , $nursery_id) {
          	$q->where('nursery_id', $nursery_id);
            $q->where('name', 'LIKE', "%{$query}%");
  			
        })
        ->when($date, function ($q) use ($date) {
            $q->whereDate('created_at', $date);
        });
    
        $kids = Kid::where('nursery_id',$nursery_id)->count();
        $teachers = Teacher::where('nursery_id',$nursery_id)->count();
        
        $kidAttendanceCount = KidAttendance::whereDate('date', $date)->where('type','Present')
        ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
        ->count();

        $teacherAttendanceCount = TeacherAttendance::whereDate('date', $date)->where('type','Present')
        ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
        ->count();
        $reports = $reports->get();
    
        foreach ($reports as $report) {
            $report->food_management = json_decode($report->food_management);
        }
    
        $classrooms = Classroom::select('name', 'id')->where('nursery_id',$nursery_id)->get();
    
        $reportHtml = view('backend.reports.search_results', compact('reports', 'classrooms'))->render();
        $countHtml = view('backend.reports.rowSearch', compact('kids','teachers','teacherAttendanceCount','kidAttendanceCount'))->render();
    
        return response()->json([
            'reports' => $reportHtml,
            'count' => $countHtml,
        ]);
    }
    public function filterRooms(Request $request)
    { 
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $classroomId = $request->input('q');
        $date = $request->input('date');
    
        $reportsQuery = Report::whereHas('kid', function ($q) use ($classroomId , $nursery_id) {
            $q->where('nursery_id', $nursery_id);
			$q->where('classroom_id', $classroomId);
           
        });
    
        if ($date) {
            $reportsQuery->whereDate('created_at', $date);
        }
    
        $reports = $reportsQuery->get();
    
        $kids = Kid::where('nursery_id',$nursery_id)->count();
        $teachers = Teacher::where('nursery_id',$nursery_id)->count();
        
        $kidAttendanceCount = KidAttendance::whereDate('date', $date)->where('type','Present')
        ->whereIn('kid_id', Kid::where('nursery_id', $nursery_id)->pluck('id'))
        ->whereIn('kid_id', Kid::where('classroom_id', $classroomId)->pluck('id'))
        ->count();

        $teacherAttendanceCount = TeacherAttendance::whereDate('date', $date)->where('type','Present')
        ->whereIn('teacher_id', Teacher::where('nursery_id', $nursery_id)->pluck('id'))
        
        ->count();
        
    
        foreach ($reports as $report) {
            $report->food_management = json_decode($report->food_management);
        }
    
        $classrooms = Classroom::select('name', 'id')->where('nursery_id',$nursery_id)->get();
    
        $reportHtml = view('backend.reports.search_results', compact('reports', 'classrooms'))->render();
        $countHtml = view('backend.reports.rowSearch', compact('kids','teachers','teacherAttendanceCount','kidAttendanceCount'))->render();
    
        return response()->json([
            'reports' => $reportHtml,
            'count' => $countHtml,
        ]);
       
    }

   	public function export(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

     // dd($request->all());
        $query = Report::with('kid')->whereHas('kid', function ($q) use ($nursery_id) {
            $q->where('nursery_id', $nursery_id);
        });

        if ($request->filled('q')) {
            $query->whereHas('kid', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->input('q') . '%');
            });
        }

        if ($request->filled('rooms')) {
            $query->whereHas('kid', function ($q) use ($request) {
                $q->where('classroom_id', $request->input('rooms'));
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->input('date'));
        }

        $filteredReports = $query->get();
     // dd($filteredReports);

        return Excel::download(new ReportExport($filteredReports), 'Report.xlsx');
    }
   public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');
    
            if (is_array($ids)) {
          
                Report::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Kid Report deleted successfully.']);
        }
    
        return response()->json(['error' => 'Invalid request.'], 400);
    }
    
}

