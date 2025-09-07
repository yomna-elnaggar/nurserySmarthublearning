<?php

namespace App\Http\Controllers\dashboard\kid;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\Holiday;
use Illuminate\Http\Request;
use App\Models\KidAttendance;
use Illuminate\Support\Facades\DB;
use App\Exports\KidAttendanceExport;
use App\Http\Controllers\Controller;
use App\Models\MarkHoliday;
use App\Models\Classroom;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class KidAttendanceController extends Controller
{

    public function index(Request $request)
    {
         $nursery_id = auth('admin')->user()->nursery_id;
        $addkids = DB::table('kids')->select('id', 'name')->where('nursery_id',$nursery_id)->get();
        $currentYear = date('Y');
        $currentMonth = date('m');
        if ($request->has('month')) {
            $monthYear = explode('-', $request->input('month'));
            $currentYear = $monthYear[0];
            $currentMonth = $monthYear[1];
        }
        $kids = DB::table('kids')->select('id', 'name')->where('nursery_id',$nursery_id)->paginate(20)->appends(['month' => "$currentYear-$currentMonth"]);

        $attendanceRecords = DB::table('kid_attendances')
            ->join('kids', 'kid_attendances.kid_id', '=', 'kids.id')
            ->whereYear('kid_attendances.date', $currentYear)
            ->whereMonth('kid_attendances.date', $currentMonth)
            ->select('kids.id as kid_id', 'kids.name', 'kid_attendances.date', 'kid_attendances.type')->where('kids.nursery_id', $nursery_id)
            ->get()
            ->groupBy('kid_id');
      	$getHolidays = MarkHoliday::all();
      	$class_rooms = Classroom::select('id', 'name', 'status')
    		->where('nursery_id', $nursery_id)
    		->where('status', 'active')
    		->latest()
    		->get();

        return view('backend.attendanceAndleaves.kidAttend', compact('class_rooms','getHolidays','kids', 'addkids','attendanceRecords', 'currentYear', 'currentMonth'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kid_ids' => 'required|array',
            'kid_ids.*' => 'exists:kids,id',
            'year' => 'required|numeric',
            'month' => 'required|numeric',
            'day' => 'nullable|numeric',
        ]);

        $date = null;
        if ($request->attendance_type === 'month') {
            $year = $request->year;
            $month = $request->month;

            for ($day = 1; $day <= Carbon::parse("$year-$month")->daysInMonth; $day++) {
                $date = Carbon::create($year, $month, $day)->toDateString();
                $getDay = Carbon::create($year, $month, $day)->format('l');
                $getHolidays = MarkHoliday::where('nursery_id', auth('admin')->user()->nursery_id)
                ->get();
                $typeHoliday = 'Present';
              	foreach ($getHolidays as $holiday) {
				    if ($getDay === $holiday->day) {
				        $typeHoliday = 'Holiday';

				    }
				}
              	//$type = 'Present';

                // Check if the date is a holiday
                //$holidays = Holiday::where('start_date', '<=', $date)
                //    ->where('end_date', '>=', $date)
                //    ->where('nursery_id', $request->nursery_id)
                //    ->get();
//
                //if ($holidays->isNotEmpty()) {
                  //  $type = 'Holiday';
                //}

                // Iterate through each kid and update or insert attendance
                foreach ($request->kid_ids as $kid_id) {
                    DB::table('kid_attendances')->updateOrInsert(
                        ['kid_id' => $kid_id, 'date' => $date],
                        ['type' => $typeHoliday, 'updated_at' => now()]
                    );
                }
            }

        } else {
            $date = Carbon::create($request->year, $request->month, $request->day)->toDateString();
            $getDay = Carbon::create($request->year, $request->month, $request->day)->format('l');
            $getHolidays = MarkHoliday::where('nursery_id', auth('admin')->user()->nursery_id)
            ->get();
            $typeHoliday = 'Present';
              	foreach ($getHolidays as $holiday) {
				    if ($getDay === $holiday->day) {
				        $typeHoliday = 'Holiday';

				    }
				}

            foreach ($request->kid_ids as $kid_id) {
                DB::table('kid_attendances')->updateOrInsert(
                    ['kid_id' => $kid_id, 'date' => $date], // Condition to check for existing record
                    ['type' => $typeHoliday, 'updated_at' => now()] // Data to update or insert
                );
            }
        }

        flash()->success('تم اضافة البيانات بنجاح', 'نجاح!');

        return redirect()->route('attendKid.index');
    }


    public function getAttendance($id, Request $request)
    {
        $selectedMonth = $request->input('month');
        $kid = Kid::findOrFail($id);

        $kidAttendances = collect();

        if ($kid->kidAttendances) {
            $month = Carbon::parse($selectedMonth);
            $startOfMonth = $month->startOfMonth()->toDateString();
            $endOfMonth = $month->endOfMonth()->toDateString();

            $kidAttendances = $kid->kidAttendances()
                ->whereBetween('date', [$startOfMonth, $endOfMonth])
                ->get();

            // Filtering based on selected month and year
            if ($selectedMonth) {
                $selectedMonth = Carbon::parse($selectedMonth)->format('Y-m');
                $kidAttendances = $kidAttendances->filter(function ($attendance) use ($selectedMonth) {
                    return Carbon::parse($attendance->date)->format('Y-m') == $selectedMonth;
                });
            }

            $kidAttendances = $kidAttendances->map(function ($kidAttendance) {
                return [
                    'date' =>$kidAttendance->date,
                    'type' => $kidAttendance->type
                ];
            });
        }

        return response()->json($kidAttendances);
    }

    public function export()
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;


        return Excel::download(new KidAttendanceExport($nursery_id), 'KidsAttendance.xlsx');
    }
  public function search(Request $request)
    {
        $nursery_id = auth('admin')->user()->nursery_id;
        $addkids = DB::table('kids')->select('id', 'name')->get();
        $currentYear = date('Y');
        $currentMonth = date('m');

        // Check if the month is provided in the request and update $currentYear and $currentMonth
        if ($request->has('month')) {
            $monthYear = explode('-', $request->input('month'));
            $currentYear = $monthYear[0];
            $currentMonth = $monthYear[1];
        }

        // Get the search query for kids' names
        $query = $request->input('q');
        $roomId = $request->input('rooms');

        // Start building the kids query
        $kidsQuery = DB::table('kids')
            ->select('id', 'name')
            ->where('nursery_id', $nursery_id);  // Ensure it only gets kids for the specific nursery

        // If the user is searching by name, apply the query
        if ($query) {
            $kidsQuery->where('name', 'LIKE', '%' . $query . '%');
        }

        if ($roomId) {
            $kidsQuery->where('classroom_id', $roomId);
        }


        // Fetch the kids data with pagination and pass the month value in the pagination links
        $kids = $kidsQuery->paginate(9)->appends([
            'month' => "$currentYear-$currentMonth",
            'q' => $query
        ]);

        // Get attendance records for the filtered kids based on the selected month and year
        $attendanceRecords = DB::table('kid_attendances')
            ->join('kids', 'kid_attendances.kid_id', '=', 'kids.id')
            ->whereYear('kid_attendances.date', $currentYear)
            ->whereMonth('kid_attendances.date', $currentMonth)
            ->whereIn('kids.id', $kids->pluck('id'))  // Only fetch attendance for the filtered kids
            ->select('kids.id as kid_id', 'kids.name', 'kid_attendances.date', 'kid_attendances.type')
            ->get()
            ->groupBy('kid_id');

        // Return the JSON response with the rendered view
        return response()->json(view('backend.attendanceAndleaves.kidAttendSearch', compact('kids', 'addkids', 'attendanceRecords', 'currentYear', 'currentMonth'))->render());
    }
  
  
  
  public function updateType(Request $request)
  {
      $request->validate([
          'kid_id' => 'required|exists:kids,id',
          'date' => 'required|date',
          'type' => 'required|in:Present,Absent,Holiday',
      ]);

      $attendance = KidAttendance::where('kid_id', $request->kid_id)
          ->where('date', $request->date)
          ->first();

      if ($attendance) {
          $attendance->type = $request->type;
          $attendance->save();
      }

      return response()->json(['status' => 'success']);
  }

}
