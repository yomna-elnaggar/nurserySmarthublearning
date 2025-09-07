<?php

namespace App\Http\Controllers\dashboard\classrooms;

use App\Models\Group;
use App\Models\Subject;
use App\Models\Classroom;
use App\Models\Kid;
use App\Models\Teacher;
use App\Traits\FilterTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\UploadSingleImageTrait;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\ClassRoomsRequest;

class ClassRoomsController extends Controller
{
    use UploadSingleImageTrait, FilterTrait;

    public function index()
    {
    if (Auth::guard('admin')->user()->can('access classroom')) {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

        $classrooms = Classroom::select('id', 'name', 'status', 'image')->where('nursery_id',$nursery_id)->paginate(9);
        $subjects = Subject::where('nursery_id',$nursery_id)->active()->get();

        return view('backend.center-management.classrooms.index', compact('subjects', 'classrooms'));
    } else {
        return abort(403, 'Unauthorized action.');
    }
    }

    public function store(ClassRoomsRequest $request)
    {
        if (Auth::guard('admin')->user()->can('add classroom')) {
            $validated = $request->validated();

            if($validated) {
                $imagePath = $this->processSingleImage($request->file('image'), 'upload/ClassRoom');
                $classroom = Classroom::create([
                    'name' => $request->name,
                    'status' =>$request->status,
                    'image' => $imagePath,
                    'nursery_id' => Auth::guard('admin')->user()->nursery_id
                ]);

                $classroom->subjects()->sync($request->subjects_id);


                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }

            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
    public function update(ClassRoomsRequest $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit classroom')) {
            $classrooms = Classroom::findOrFail($id);
            $validated = $request->validated();
            // $nursery_id = auth('admin')->user()->nursery_id;
            if ($validated) {
                if ($request->hasFile('image')) {

                    if ($classrooms->image) {
                        Storage::disk('public')->delete($classrooms->image);
                    }
                    $imagePath = $this->processSingleImage($request->file('image'), 'upload/ClassRoom');
                } else {
                    $imagePath = $classrooms->image;
                }
                $classrooms->name = $request->name;
                $classrooms->status = $request->status;
                $classrooms->image = $imagePath;
                $classrooms->nursery_id = Auth::guard('admin')->user()->nursery_id;
                $classrooms->update();

                $classrooms->subjects()->sync($request->subjects_id);

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    // === Live Search with Status Ajax
    public function filterStatus(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;

        $req = $request->status;
        $classrooms =Classroom::select('id', 'name', 'status', 'image')
        ->where('nursery_id',$nursery_id)->with('kids')
        ->when($req, function ($query, $req) {
            return $query->where('status', $req);
        })
        ->get();
        $subjects = Subject::where('nursery_id',$nursery_id)->active()->get();
        return view('components.classrooms.cardClassrooms', compact('subjects','classrooms'))->render();
    }
    // === Live Search with Ajax
    public function filterSearch(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $req = $request->q;
        $classrooms =Classroom::select('id', 'name', 'status', 'image')->where
        ('name', 'LIKE', '%' . $req . '%')->
        where('nursery_id',$nursery_id)->with('kids')
            ->get();
        $subjects = Subject::where('nursery_id',$nursery_id)->active()->get();
        return view('components.classrooms.cardClassrooms', compact('subjects','classrooms'))->render();

    }

    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete classroom')) {
            $classrooms = Classroom::findOrFail($id);
            if ($classrooms->image) {
                Storage::disk('public')->delete($classrooms->image);
            }
            $classrooms->delete();
            toastr()->closeButton()->addSuccess(trans('message.delete'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function showTeacher($classroom_id)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        if (Auth::guard('admin')->user()->can('access teacher')) {
            $classroom = Classroom::findOrFail($classroom_id);
            $Teachers = $classroom->teachers()->paginate(9);

            $classrooms = Classroom::select('name', 'id')->where('nursery_id',$nursery_id)->get();

            return view('backend.center-management.classrooms.showTeachersByClassroom', compact('Teachers', 'classroom','classrooms'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function showKid($classroom_id)
    {
        if (Auth::guard('admin')->user()->can('access kid')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $classroom = Classroom::findOrFail($classroom_id);
             $kids = $classroom->kids()->paginate(9);

            $classrooms = Classroom::select('id','name')->where('nursery_id',$nursery_id)->get();
            $groups = Group::select('id','name')->where('nursery_id',$nursery_id)->get();

            return view('backend.center-management.classrooms.showStudentsByClassroom',compact('kids','classrooms','groups','classroom'));
        }else {

            return abort(403, 'Unauthorized action.');
        }

    }

  public function filterStudentsSearch(Request $request)
  {
      $classroom_id = $request->classroom_id;
      $query = $request->q;

      // Fetch students matching search query in the specific classroom
      $kids = Kid::where('classroom_id', $classroom_id)
                     ->where('name', 'LIKE', '%' . $query . '%')
                     ->get();

      return view('backend.center-management.classrooms.studentSearch', compact('kids'))->render();
  }

  public function filterStudentsStatus(Request $request)
  {
      $classroom_id = $request->classroom_id;
      $status = $request->status;

      // Fetch students with specific status in the specific classroom
      $kids = Kid::where('classroom_id', $classroom_id)
                     ->when($status, function ($query, $status) {
                         return $query->where('status', $status);
                     })
                     ->get();

      return view('backend.center-management.classrooms.studentSearch', compact('kids'))->render();
  }

   public function filterTeachersSearch(Request $request)
  {
      $classroom_id = $request->classroom_id;
      $query = $request->q;
      $Teachers = Teacher::whereHas('classrooms', function ($q) use ($classroom_id) {
                          $q->where('classroom_id', $classroom_id);
                      })
                      ->where('name', 'LIKE', '%' . $query . '%')
                      ->get();

      return view('backend.center-management.classrooms.teacherSearch', compact('Teachers'))->render();
  }

  public function filterTeachersStatus(Request $request)
  {
      $classroom_id = $request->classroom_id;
      $status = $request->status;
      $Teachers = Teacher::whereHas('classrooms', function ($q) use ($classroom_id) {
                          $q->where('classroom_id', $classroom_id);
                      })
                      ->when($status, function ($query, $status) {
                          return $query->where('status', $status);
                      })
                      ->get();

      return view('backend.center-management.classrooms.teacherSearch', compact('Teachers'))->render();
  }






}
