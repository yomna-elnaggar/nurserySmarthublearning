<?php

namespace App\Http\Controllers\dashboard\teacher;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Holiday;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\MarkHoliday;
use App\Traits\FilterTrait;
use Illuminate\Http\Request;
use App\Exports\TeacherExport;
use App\Models\TeacherAttendance;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    use  FilterTrait;
   public function index(Request $request)
    {
        if (Auth::guard('admin')->user()->can('access teacher')) {
            $status = $request->status;

            $TeachersQuery = Teacher::with('groups', 'classrooms')
            ->forNursery();

            if ($status) {
                $TeachersQuery->where('status', $status);
            }

            $teachers = $TeachersQuery->latest()->paginate(30);
            $allCount = Teacher::forNursery()->count();
            $activeCount = Teacher::forNursery()->where('status', 'active')->count();
            $inactiveCount = Teacher::forNursery()->where('status', 'inactive')->count();
            $pendingCount = Teacher::forNursery()->where('status', 'pending')->count();

            $classrooms = Classroom::select('id', 'name')->forNursery()->active()->get();

            return view('backend.center-management.teachers.index',compact(
                'teachers', 'allCount',
                'activeCount',
                'inactiveCount',
                'pendingCount',
                'classrooms'));
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function teacherProfile($id)
    {
        if (Auth::guard('admin')->user()->can('access teacher')) {

            $nursery_id = auth('admin')->user()->nursery_id;
            $teacher = Teacher::with(['groups', 'subjects', 'classrooms'])->findOrFail($id);
			//dd($teacher);
            $teacher->group_names = $teacher->groups->pluck('name')->toArray();
            $teacher->subject_names = $teacher->subjects->pluck('name')->toArray();
            $teacher->classroom_names = $teacher->classrooms->pluck('name')->toArray();

            $classrooms = Classroom::select('id', 'name')->where('nursery_id',$nursery_id)->active()->get();
            $groups = Group::select('id', 'name')->where('nursery_id',$nursery_id)->active()->get();
            $subjects = Subject::select('id', 'name')->where('nursery_id',$nursery_id)->active()->get();
            // Get the current month start and end dates
            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

            // Filter teacher attendances for the current month
            $teacherAttendances = $teacher->teacherAttendances()
           ->whereBetween('date', [$startOfMonth, $endOfMonth])
           ->get();

            $totalDays = $teacherAttendances->count();
            $presentCount = $teacherAttendances->where('type', 'Present')->count();
            $absentCount = $teacherAttendances->where('type', 'Absent')->count();
            $holidaysCount = $teacherAttendances->where('type', 'Holiday')->count();
            $attendanceRate = $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 2) : 0;

            $notes = $teacher->notes ?? null;

            $teacherFolders = $teacher->folders()->with('files')->get();
            $teacherFiles = $teacher->files()->get();
           // dd($teacherFiles);
            $teacherFoldersArray = $teacherFolders->toArray();
            $teacherFilesArray = $teacherFiles->toArray();

            $combinedData = array_merge($teacherFoldersArray, $teacherFilesArray);

            return view('backend.center-management.teachers.continue_info', compact(
                'teacher', 'classrooms', 'groups', 'subjects', 'teacherAttendances', 'attendanceRate',
                 'presentCount', 'absentCount', 'holidaysCount','notes','combinedData'
            ));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function filterSearch(Request $request)
    {
        $search = $request->q;
        $rooms = $request->rooms;
        $status = $request->status;

        $query = Teacher::forNursery();

        if ($search) {
            $query->where('name', 'LIKE', '%'. $search . '%');
        }

        if ($rooms) {
            $query->whereHas('classrooms', function ($query) use ($rooms) {
                $query->where('classroom_id', $rooms);
            });
        }


        if ($status) {
            $query->where('status', $status);
        }

        $teachers = $query->with(['classrooms', 'groups'])->get();

        $html = view('backend.center-management.teachers.partiale.tr', compact('teachers'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }
    public function saveRecord(Request $request)
    {
        if ( Auth::guard('admin')->user()->can('add teacher')) {
       // dd($request->all());
       try {
            $validatedData = $request->validate([
                'name' => 'required|string',
                 'phone_number' => [
                    'required',
                    'unique:teachers,phone_number',
                    'regex:/^01[0125][0-9]{8}$/'
                ],
              	'base_salary' => 'required|numeric',
                'adderss' => 'nullable|string',
                'gender' => 'nullable|string',
                'status' => 'nullable|string',
                'birth_date' => 'nullable|date',
                'email' => 'nullable|string',
            ]
                ,  [
                'phone_number.regex' => 'The phone number must be a valid Egyptian mobile number (e.g., 01xxxxxxxx).',
              ]

           );

            $nursery_id = auth('admin')->user()->nursery_id;
            DB::beginTransaction();

            $teacher = new Teacher;
            $teacher->name = $validatedData['name'];
            $teacher->phone_number = $validatedData['phone_number'];
            $teacher->email = $validatedData['email'];
            $teacher->adderss = $validatedData['adderss'];
            $teacher->status = $validatedData['status'];
            $teacher->birth_date = Carbon::createFromFormat('m/d/Y', $validatedData['birth_date'])->format('Y-m-d');
            $teacher->gender = $validatedData['gender'];
         	$teacher->base_salary = $validatedData['base_salary'];
            $teacher->nursery_id = $nursery_id;
            $teacher->save();
         
         	$date = Carbon::now()->format('Y-m-d');
            $teacher->salaries()->create([
                'month' => $date,
                'base_salary' => $validatedData['base_salary'],
                'bonus' => 0,
                'deduction' => 0,
                'net_salary' => $validatedData['base_salary'],
                'nursery_id' => $nursery_id,
            ]);

            $teacher_id = $teacher->id;
            $this->markAttendanceForHolidays($teacher_id);
            DB::commit();

            toastr()->closeButton()->addSuccess(trans('message.success'));

            return redirect()->route('teacherProfile', $teacher->id);
        } catch (ValidationException $e) {

            toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());

            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {

            DB::rollback();

            toastr()->escapeHtml(false)->addError(trans('message.failed'));

            return redirect()->back();
        }
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function updateRecord(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit teacher')) {
        // dd($request->all());
                     
        try {
           $teacher = Teacher::findOrFail($request->id);
               $validatedData = $request->validate([
                'name' => 'required|string',
                'phone_number' => [
                    'required',
                    'regex:/^01[0125][0-9]{7,}$/',
                    Rule::unique('teachers', 'phone_number')->ignore($teacher->id),
                ],
                'base_salary' => 'required|numeric',
                'email' => 'nullable|string',
                'adderss' => 'nullable',
                'status' => 'nullable',
                'birth_date' => 'nullable|date',
                'gender' => 'nullable|string',
            ], [
                'phone_number.regex' => 'Please enter a valid Egyptian phone number.',
            ]);
           // $teacher = Teacher::findOrFail($request->id);

            $teacher->name = $validatedData['name'];
            $teacher->phone_number = $validatedData['phone_number'];
            $teacher->email = $validatedData['email'];
            $teacher->adderss = $validatedData['adderss'];
            $teacher->status = $validatedData['status'];
            $teacher->birth_date = Carbon::createFromFormat('m/d/Y', $validatedData['birth_date'])->format('Y-m-d');
            $teacher->gender = $validatedData['gender'];
          	$teacher->base_salary = $validatedData['base_salary'];
            $teacher->save();
          
          	$teacher->salaries()->updateOrCreate(
                    [
                        'month' => now()->format('Y-m-d'), 
                    ],
                    [
                        'base_salary' => $validatedData['base_salary'],
                        'bonus' => 0,
                        'deduction' => 0,
                        'net_salary' => $validatedData['base_salary'],
                        'nursery_id' => $teacher->nursery_id, 
                    ]
                );

            toastr()->closeButton()->addSuccess(trans('message.edit'));

            return redirect()->back();
        } catch (ValidationException $e) {
            toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());

            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            toastr()->escapeHtml(false)->addError(trans('message.failed'));

            return redirect()->back();
        }
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function deleteRecord(Request $request)
    {
        if (Auth::guard('admin')->user()->can('delete teacher')) {

        try {
            $teacher = Teacher::findOrFail($request->id);
            $teacher->delete();

            toastr()->closeButton()->addSuccess(trans('message.delete'));

            return redirect()->back();
        } catch (\Exception $e) {
            toastr()->escapeHtml(false)->addError(trans('message.failed'));

            return redirect()->back();
        }
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function export()
    {
        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new TeacherExport($nurseryId), 'teachers.xlsx');
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

            if (is_array($ids)) {

                Teacher::whereIn('id', $ids)->delete();
            return response()->json(['success' => 'Kids deleted successfully.']);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }


    public function markAttendanceForHolidays($teacher_id)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $holidays = Holiday::where('nursery_id', $nursery_id)->where('start_date', '>=', now())->get();
    	 $markHolidays = MarkHoliday::where('nursery_id', $nursery_id)->where('date', '>=', now())->get();
        if ($holidays->isEmpty()) {
            return;
        }

        foreach ($holidays as $holiday) {
            $startHoliday = Carbon::parse($holiday->start_date);
            $endHoliday = Carbon::parse($holiday->end_date);

            for ($date = $startHoliday; $date->lte($endHoliday); $date->addDay()) {
                TeacherAttendance::create([
                    'type' => 'holiday',
                    'date' => $date->format('Y-m-d'),
                    'teacher_id' => $teacher_id
                ]);
            }
        }

        foreach ($markHolidays as $holiday) {
            $date = Carbon::parse($holiday->date);
            TeacherAttendance::create([
                    'type' => 'holiday',
                    'date' => $date->format('Y-m-d'),
                    'teacher_id' => $teacher_id
                ]);

        }
    }


}
