<?php

namespace App\Http\Controllers\dashboard\teacher;

use Carbon\Carbon;
use App\Models\Holiday;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\TeacherAttendance;
use Illuminate\Support\Facades\DB;
use Flasher\Prime\FlasherInterface;
use App\Http\Controllers\Controller;
use App\Models\MarkHoliday;
use Illuminate\Support\Facades\Auth;
use App\Exports\TeacherAttendanceExport;

class TeacherAttendanceController extends Controller
{


    public function index(Request $request)
    {
      	$nursery_id = auth('admin')->user()->nursery_id;
        $addTeacher = DB::table('teachers')->select('id', 'name')->where('nursery_id',$nursery_id)->get();
        $currentYear = date('Y');
        $currentMonth = date('m');

        if ($request->has('month')) {
            $monthYear = explode('-', $request->input('month'));
            $currentYear = $monthYear[0];
            $currentMonth = $monthYear[1];
        }

        $teachers = DB::table('teachers')->select('id', 'name')->where('nursery_id',$nursery_id)->paginate(20)->appends(['month' => "$currentYear-$currentMonth"]);

        $attendanceRecords = DB::table('teacher_attendances')
            ->join('teachers', 'teacher_attendances.teacher_id', '=', 'teachers.id')
            ->whereYear('teacher_attendances.date', $currentYear)
            ->whereMonth('teacher_attendances.date', $currentMonth)
            ->select('teachers.id as teacher_id', 'teachers.name', 'teacher_attendances.date', 'teacher_attendances.type')->where('teachers.nursery_id', $nursery_id) 
            ->get()
            ->groupBy('teacher_id');
      $getHolidays = MarkHoliday::all();

        return view('backend.attendanceAndleaves.teacherAttend', compact('getHolidays','teachers','addTeacher', 'attendanceRecords', 'currentYear', 'currentMonth'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'teacher_ids' => 'required|array',
            'teacher_ids.*' => 'exists:teachers,id',
            'year' => 'required|numeric',
            'month' => 'required|numeric',
            'day' => 'nullable|numeric',
            'check_in' => 'required',
            'check_out' => 'required',
            'half_day' => 'required|in:yes,no',
        ]);
    
        $date = null;
        $checkIn = Carbon::createFromFormat('h:i A', $request->check_in)->format('H:i:s');
        $checkOut = Carbon::createFromFormat('h:i A', $request->check_out)->format('H:i:s');
    
        if ($request->attendance_type === 'month') {
            $year = $request->year;
            $month = $request->month;
            
            for ($day = 1; $day <= Carbon::parse("$year-$month")->daysInMonth; $day++) {
                $date = Carbon::createFromDate($year, $month, $day)->toDateString();
              	$getDay = Carbon::create($year, $month, $day)->format('l');
                $getHolidays = MarkHoliday::where('nursery_id', auth('admin')->user()->nursery_id)
                ->get();
                $typeHoliday = 'Present';
              	foreach($getHolidays as $holiday) {
                	if($getDay === $holiday->day) $typeHoliday = 'Holiday'; 
                }
                //$type = 'Present';
    
                // Check if the date is a holiday
                //$holidays = Holiday::where('start_date', '<=', $date)
                //    ->where('end_date', '>=', $date)
                //    ->where('nursery_id', $request->nursery_id)
                //    ->get();
    
                //if ($holidays->isNotEmpty()) {
                //    $type = 'Holiday';
              //  }
    
                // Iterate through each teacher and update or insert attendance
                foreach ($request->teacher_ids as $teacher_id) {
                    DB::table('teacher_attendances')->updateOrInsert(
                        ['teacher_id' => $teacher_id, 'date' => $date], // Condition to check for existing record
                        [
                            'check_in' => $checkIn,
                            'check_out' => $checkOut,
                            'half_day' => $request->half_day,
                            'type' => $typeHoliday,
                            'updated_at' => now() // Only update timestamp
                        ]
                    );
                }
            }
    
        } else {
            $date = Carbon::create($request->year, $request->month, $request->day)->toDateString();
            $getDay = Carbon::create($request->year, $request->month, $request->day)->format('l');
            $getHolidays = MarkHoliday::where('nursery_id', auth('admin')->user()->nursery_id)
            ->get();
            $typeHoliday = 'Present';
          	foreach($getHolidays as $holiday) {
                	if($getDay === $holiday->day) $typeHoliday = 'Holiday'; 
            }
            // Iterate through each teacher and update or insert attendance
            foreach ($request->teacher_ids as $teacher_id) {
                DB::table('teacher_attendances')->updateOrInsert(
                    ['teacher_id' => $teacher_id, 'date' => $date], // Condition to check for existing record
                    [
                        'check_in' => $checkIn,
                        'check_out' => $checkOut,
                        'half_day' => $request->half_day,
                        'type' => $typeHoliday,
                        'updated_at' => now() 
                    ]
                );
            }
        }
    
        flash()->success('تم اضافة البيانات بنجاح', 'نجاح!');
    
        return redirect()->route('attendTeacher.index');
    }
    

    public function getAttendance($id, Request $request)
    {
        $selectedMonth = $request->input('month');
        $teacher = Teacher::findOrFail($id);

        $teacherAttendances = collect();

        if ($teacher->teacherAttendances) {
            $month = Carbon::parse($selectedMonth);
            $startOfMonth = $month->startOfMonth()->toDateString();
            $endOfMonth = $month->endOfMonth()->toDateString();

            $teacherAttendances = $teacher->teacherAttendances()
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            $teacherAttendances = $teacherAttendances->map(function ($teacherAttendance) {
                return [
                    'date' => Carbon::parse($teacherAttendance->date)->format('Y-m-d'),
                    'check_in' => $teacherAttendance->check_in,
                    'check_out' => $teacherAttendance->check_out,
                    'type' => $teacherAttendance->type
                ];
            });
        }

        return response()->json($teacherAttendances);
    }

    public function export()
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

       
        return Excel::download(new TeacherAttendanceExport($nursery_id), 'TeacherAttendance.xlsx');
    }
  
   public function search(Request $request)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $addTeacher = DB::table('teachers')->select('id', 'name')->get();
        $currentYear = date('Y');
        $currentMonth = date('m');
        
        // Check if the month is provided in the request and update $currentYear and $currentMonth
        if ($request->has('month')) {
            $monthYear = explode('-', $request->input('month'));
            $currentYear = $monthYear[0];
            $currentMonth = $monthYear[1];
        }

        // Get the search query for teachers' names
        $query = $request->input('q');
        
        // Start building the teachers query
        $teachersQuery = DB::table('teachers')
            ->select('id', 'name')
            ->where('nursery_id', $nursery_id);  // Ensure it only gets teachers for the specific nursery

        // If the user is searching by name, apply the query
        if ($query) {
            $teachersQuery->where('name', 'LIKE', '%' . $query . '%');
        }

        // Fetch the teachers data with pagination and pass the month value in the pagination links
        $teachers = $teachersQuery->paginate(9)->appends([
            'month' => "$currentYear-$currentMonth",
            'q' => $query
        ]);

        // Get attendance records for the filtered teachers based on the selected month and year
        $attendanceRecords =  DB::table('teacher_attendances')
        ->join('teachers', 'teacher_attendances.teacher_id', '=', 'teachers.id')
        ->whereYear('teacher_attendances.date', $currentYear)
        ->whereMonth('teacher_attendances.date', $currentMonth)
        ->whereIn('teachers.id', $teachers->pluck('id')) 
        ->select('teachers.id as teacher_id', 'teachers.name', 'teacher_attendances.date', 'teacher_attendances.type')
        ->get()
        ->groupBy('teacher_id');

        // Return the JSON response with the rendered view
        return response()->json(view('backend.attendanceAndleaves.teacherAttendSearch', compact('teachers','addTeacher', 'attendanceRecords', 'currentYear', 'currentMonth'))->render());
    }
  
  
  public function updateType(Request $request)
  {
      $request->validate([
          'teacher_id' => 'required|exists:teachers,id',
          'date' => 'required|date',
          'type' => 'required|in:Present,Absent,Holiday',
      ]);

      $attendance = TeacherAttendance::where('teacher_id', $request->teacher_id)
          ->where('date', $request->date)
          ->first();

      if ($attendance) {
          $attendance->type = $request->type;
          $attendance->save();
      }

      return response()->json(['status' => 'success']);
  }

}
