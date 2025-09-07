<?php

namespace App\Http\Controllers\dashboard\calender;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Shcedule;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Support\Facades\View;
use DateTime;
use Illuminate\Support\Facades\Auth;


use Illuminate\Http\Request;

class ShceduleController extends Controller
{
  
  private const START_YEAR = 2000;
  
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        if (Auth::guard('admin')->user()->can('access calendar')) {
          	$nursery_id = auth('admin')->user()->nursery_id;
            $shcedule = Shcedule::with(['teacher', 'subject', 'classroom'])->where('nursery_id', $nursery_id)->get();
            // dd($shcedule);
          	
            $teachers = Teacher::where(function($q) use ($nursery_id) {
    			$q->where('status', 'active');
    			$q->where('nursery_id', $nursery_id);
			})->get();
            $subjects = Subject::where(function($q) use ($nursery_id) {
    			$q->where('status', 'active');
    			$q->where('nursery_id', $nursery_id);
			})->get();
            $classrooms = Classroom::where(function($q) use ($nursery_id) {
    			$q->where('status', 'active');
    			$q->where('nursery_id', $nursery_id);
			})->get();
            $listOfYear = $this->getYears();
            $hoursArr = $this->generateHoursArray();

            // print_r($hoursArr);

            return view('backend.calender.schedual.teacherSchedual', compact('listOfYear','hoursArr', 'shcedule', 'teachers', 'subjects', 'classrooms'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
    public function getClassroomByTeacher(Request $request)
    {
        $teahcerIds = $request->teahcer_id;
      	$nursery_id = auth('admin')->user()->nursery_id;
        // dd($parent_id);
        $getClassroomOfTeacher = Teacher::with('classrooms')->where(function($q) use ($nursery_id, $teahcerIds) {
    			$q->where('id', $teahcerIds);
    			$q->where('nursery_id', $nursery_id);
			})->get();
        // return $getClassroomOfTeacher;
        return response()->json(['getClassroomOfTeacher' => $getClassroomOfTeacher]);
    }
    public function getSubjectOfClassroom(Request $request)
    {
        $classroomIds = $request->classRoom_id;
      	$nursery_id = auth('admin')->user()->nursery_id;
        // dd($parent_id);
        $getSubjectOfClassroom = Classroom::with('subjects')->where(function($q) use ($nursery_id, $classroomIds) {
    			$q->where('id', $classroomIds);
    			$q->where('nursery_id', $nursery_id);
			})->get();
        // return $getClassroomOfTeacher;
        return response()->json(['getSubjectOfClassroom' => $getSubjectOfClassroom]);
    }

    private function generateHoursArray()
    {
        $hoursArr = [];
    	for ($i = 6; $i < 18; $i++) {
    	    $hoursArr[] = (new DateTime("$i:00"))->format('g:i A');
    	    $hoursArr[] = (new DateTime("$i:30"))->format('g:i A');
    	}
    	// Add the last hour (6 PM)
    	$hoursArr[] = (new DateTime("18:00"))->format('g:i A');
    	return $hoursArr;
    }

    /**
     * Store a newly created resource in storage.
     */
   	public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add calendar')) {
            $validated = $request->validate([
                'teacher_id' => 'required',
                'subject_ids' => 'required',
                'classroom_id' => 'required',
                'dateSchedule' => 'required|date',
                's_time' => 'required',
                'e_time' => 'required',
                'schedule_type' => 'required'
            ]);

            if ($validated) {
                $teacher_id = $request->input('teacher_id');
                $subject_ids = $request->input('subject_ids');
                $classroom_id = $request->input('classroom_id');
                $selected_date = Carbon::parse($request->input('dateSchedule'));
                $start_time = Carbon::createFromFormat('H:i', $request->s_time)->format('g:i A');
                $end_time = Carbon::createFromFormat('H:i', $request->e_time)->format('g:i A');
                $nursery_id = Auth::guard('admin')->user()->nursery_id;

                if ($request->input('schedule_type') == 'all_weekdays') {
                  
                    $month_start = $selected_date->copy()->startOfMonth();
                    $month_end = $selected_date->copy()->endOfMonth();
                    $weekday = $selected_date->dayOfWeek;

                    $dates = collect(CarbonPeriod::create($month_start, $month_end))
                        ->filter(fn($date) => $date->dayOfWeek === $weekday)
                        ->map(fn($date) => $date->toDateString());

                    foreach ($dates as $date) {
                        Shcedule::create([
                            'teacher_id' => $teacher_id,
                            'subject_id' => $subject_ids,
                            'classroom_id' => $classroom_id,
                            'set_date' => $date,
                            'start_time' => $start_time,
                            'end_time' => $end_time,
                            'nursery_id' => $nursery_id
                        ]);
                    }
                } else {
                    // Save only for the selected date
                    Shcedule::create([
                        'teacher_id' => $teacher_id,
                        'subject_id' => $subject_ids,
                        'classroom_id' => $classroom_id,
                        'set_date' => $selected_date->toDateString(),
                        'start_time' => $start_time,
                        'end_time' => $end_time,
                        'nursery_id' => $nursery_id
                    ]);
                }

                toastr()->closeButton()->addSuccess(trans('message.success'));
                return redirect()->back();
            }

            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit calendar')) {
            $schedule = Shcedule::find($id);

            $validated = $request->validate([
                'teacher_id' => 'required|exists:teachers,id',
                'subject_id' => 'required|exists:subjects,id',
                'classroom_id' => 'required|exists:classrooms,id',
                'dateSchedule' => 'required|date',
                's_time' => 'required|date_format:H:i',
                'e_time' => 'required|date_format:H:i',
            ]);

            if ($validated) {
                $teacher_id = $request->input('teacher_id');
                $subject_id = $request->input('subject_id'); // Corrected from subject_ids
                $classroom_id = $request->input('classroom_id');
                $date = $request->input('dateSchedule');
                $start_time = Carbon::createFromFormat('H:i', $request->s_time)->format('g:i A');
                $end_time = Carbon::createFromFormat('H:i', $request->e_time)->format('g:i A');

                $schedule->teacher_id = $teacher_id;
                $schedule->subject_id = $subject_id; // Corrected from subject_ids
                $schedule->classroom_id = $classroom_id;
                $schedule->set_date = $date;
                $schedule->start_time = $start_time;
                $schedule->end_time = $end_time;
                $schedule->nursery_id = Auth::guard('admin')->user()->nursery_id;
                $schedule->save(); // Changed from update()

                toastr()->closeButton()->addSuccess(trans('message.success'));
                return redirect()->back();
            }

            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete calendar')) {
            $shcedule = Shcedule::find($id);
            // dd($shcedule);
            if (isset($shcedule)) {
                $shcedule->delete();
                toastr()->closeButton()->addSuccess(trans('message.delete'));
                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function getSchedules(Request $request)
    {
        
      	$nursery_id = auth('admin')->user()->nursery_id;
        $month = $request->query('month');
        $day = $request->query('day');
	
        $schedules = Shcedule::with(['teacher', 'subject', 'classroom'])
            ->whereMonth('set_date', $month)
            ->whereDay('set_date', $day)
            ->get();

        $hoursArr = $this->generateHoursArray();
        
      	$teachers = Teacher::where(function ($q) use ($nursery_id) {
            $q->where('status', 'active');
            $q->where('nursery_id', $nursery_id);
        })->get();
      
        $subjects = Subject::where(function ($q) use ($nursery_id) {
            $q->where('status', 'active');
            $q->where('nursery_id', $nursery_id);
        })->get();
      
        $classrooms = Classroom::where(function ($q) use ($nursery_id) {
            $q->where('status', 'active');
            $q->where('nursery_id', $nursery_id);
        })->get();

        $result = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'name' => $schedule->subject->name,
                'startTime' => $schedule->start_time,
                'endTime' => $schedule->end_time,
                'teacherName' => $schedule->teacher->name,
                'teacherId' => $schedule->teacher_id,
                'classroomId' => $schedule->classroom_id,
                'subjectId' => $schedule->subject_id,
                'teacherImage' => asset($schedule->teacher->image),
                'iconUrl' => asset('asset/assets/images/bok.png'),
            ];
        });
        return response()->json([
            'data' => view('components.scheduleTeach.componentScheduleTeach', compact('schedules', 'hoursArr', 'result', 'teachers', 'subjects', 'classrooms'))->render(),
            // 'teachers' => $this->getTeachers(),
            // 'classrooms' => $this->getClassrooms(),
            // 'subjects' => $this->getSubjects(),
        ]);
    }

    public function filterYear(Request $request)
    {
        $year = $request->query('year');
        $schedules = Shcedule::with(['teacher', 'subject', 'classroom'])
            ->whereYear('set_date', $year)
            ->get();

        $hoursArr = $this->generateHoursArray();
        $teachers = Teacher::where('status', 'active')->get();
        $subjects = Subject::where('status', 'active')->get();
        $classrooms = Classroom::where('status', 'active')->get();

        $result = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'name' => $schedule->subject->name,
                'startTime' => $schedule->start_time,
                'endTime' => $schedule->end_time,
                'teacherName' => $schedule->teacher->name,
                'teacherId' => $schedule->teacher_id,
                'classroomId' => $schedule->classroom_id,
                'subjectId' => $schedule->subject_id,
                'teacherImage' => asset($schedule->teacher->image),
                'iconUrl' => asset('asset/assets/images/bok.png'),
            ];
        });
        return response()->json([
            'data' => view('components.scheduleTeach.componentScheduleTeach', compact('schedules', 'hoursArr', 'result', 'teachers', 'subjects', 'classrooms'))->render(),
            // 'teachers' => $this->getTeachers(),
            // 'classrooms' => $this->getClassrooms(),
            // 'subjects' => $this->getSubjects(),
        ]);
    }
    public function filterClassRoom(Request $request)
    {
        $rooms = $request->query('rooms');
        $schedules = Shcedule::with(['teacher', 'subject', 'classroom'])
            ->where('classroom_id', $rooms)
            ->get();

        $hoursArr = $this->generateHoursArray();
        $teachers = Teacher::where('status', 'active')->get();
        $subjects = Subject::where('status', 'active')->get();
        $classrooms = Classroom::where('status', 'active')->get();

        $result = $schedules->map(function ($schedule) {
            return [
                'id' => $schedule->id,
                'name' => $schedule->subject->name,
                'startTime' => $schedule->start_time,
                'endTime' => $schedule->end_time,
                'teacherName' => $schedule->teacher->name,
                'teacherId' => $schedule->teacher_id,
                'classroomId' => $schedule->classroom_id,
                'subjectId' => $schedule->subject_id,
                'teacherImage' => asset($schedule->teacher->image),
                'iconUrl' => asset('asset/assets/images/bok.png'),
            ];
        });
        return response()->json([
            'data' => view('components.scheduleTeach.componentScheduleTeach', compact('schedules', 'hoursArr', 'result', 'teachers', 'subjects', 'classrooms'))->render(),
            // 'teachers' => $this->getTeachers(),
            // 'classrooms' => $this->getClassrooms(),
            // 'subjects' => $this->getSubjects(),
        ]);
    }



    public function getYears(Carbon $now = null)
    {
      	$now = $now ?? Carbon::now();
        $currentYear = $now->year;
        $years = range(self::START_YEAR, $currentYear);

        return $years;
    }
    // private function getTeachers()
    // {
    //     $teachers = Teacher::all();
    //     $teachersData = $teachers->map(function ($teacher) {
    //         return [
    //             'id' => $teacher->id,
    //             'name' => $teacher->name,
    //             'image' => asset($teacher->image),
    //         ];
    //     });
    //     return $teachersData;
    // }

    // private function getClassrooms()
    // {
    //     $classrooms = Classroom::all();
    //     $classroomsData = $classrooms->map(function ($classroom) {
    //         return [
    //             'id' => $classroom->id,
    //             'name' => $classroom->name,
    //         ];
    //     });
    //     return $classroomsData;
    // }

    // private function getSubjects()
    // {
    //     $subjects = Subject::all();

    //     $subjectsData = $subjects->map(function ($subject) {
    //         return [
    //             'id' => $subject->id,
    //             'name' => $subject->name,
    //         ];
    //     });

    //     return $subjectsData;
    // }
}
