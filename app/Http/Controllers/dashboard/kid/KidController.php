<?php

namespace App\Http\Controllers\dashboard\kid;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\User;
use App\Models\Group;
use App\Models\Holiday;
use App\Models\Parents;
use App\Models\Teacher;
use App\Models\Classroom;
use App\Models\KidInvoice;
use App\Exports\KidsExport;
use App\Models\InvoiceType;
use App\Models\MarkHoliday;
use App\Traits\FilterTrait;
use Illuminate\Http\Request;
use App\Models\KidAttendance;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\ValidationException;
use App\Models\Nursery;

class KidController extends Controller
{
    use  FilterTrait;

    public function index(Request $request)
    {
        if (Auth::guard('admin')->user()->can('access kid')) {
            $status = $request->status;
           	$nursery = Auth::guard('admin')->user()->nursery;
          //dd($nursery);
          	$kidsCount = Kid::forNursery()->count();
          	

            $kidsQuery = Kid::with('groups', 'parent', 'classroom')
                ->forNursery();

            if ($status) {
                $kidsQuery->where('status', $status);
            }

            $kids = $kidsQuery->latest()->paginate(30);

            $allCount = Kid::forNursery()->count();
            $activeCount = Kid::forNursery()->where('status', 'active')->count();
            $inactiveCount = Kid::forNursery()->where('status', 'inactive')->count();
            $pendingCount = Kid::forNursery()->where('status', 'pending')->count();

            $classrooms = Classroom::select('id', 'name')->forNursery()->active()->get();
            $groups = Group::select('id', 'name')->forNursery()->active()->get();

            return view('backend.center-management.students.index', compact(
                'kids',
                'allCount',
                'activeCount',
                'inactiveCount',
                'pendingCount',
                'classrooms',
                'groups',
              	'kidsCount',
              	'nursery'
            ));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function kidProfile($id)
    {
        if (Auth::guard('admin')->user()->can('access kid')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $teachers = Teacher::where('nursery_id',$nursery_id)->get();
            $kid = Kid::findOrFail($id);
            $kid->group_name = optional($kid->group)->name ?? trans('dashboard.nothing');
            $kid->classroom_name = optional($kid->classroom)->name ?? trans('dashboard.nothing');
            $kid->father = optional($kid->parent)->father_name ?? trans('dashboard.nothing');
            $kid->mother = optional($kid->parent)->mother_name ?? trans('dashboard.nothing');
            $classrooms = Classroom::select('id', 'name')->where('nursery_id',$nursery_id)->active()->get();
            $groups = Group::select('id','name')->where('nursery_id',$nursery_id)->active()->get();
            $invoiceTypes = InvoiceType::select('id','name')->get();

            $startOfMonth = Carbon::now()->startOfMonth()->toDateString();
            $endOfMonth = Carbon::now()->endOfMonth()->toDateString();

            $kidAttendances = $kid->kidAttendances()
            ->whereBetween('date', [$startOfMonth, $endOfMonth])
            ->get();
            $totalDays = $kidAttendances->count();
            $presentCount = $kidAttendances->where('type', 'Present')->count();
            $absentCount = $kidAttendances->where('type', 'Absent')->count();
            $holidaysCount = $kidAttendances->where('type', 'Holiday')->count();
            $attendanceRate = $totalDays > 0 ? round(($presentCount / $totalDays) * 100, 2) : 0;

            $notes = $kid->notes()->latest()->get() ?? null;

            $kidFolders = $kid->folders()->with('files')->get();
            $kidFiles = $kid->files()->get();
            $kidFoldersArray = $kidFolders->toArray();
            $kidFilesArray = $kidFiles->toArray();

            $combinedData = array_merge($kidFoldersArray, $kidFilesArray);

            $fromDate = request('from_date');
            $toDate = request('to_date');

            $invoices = KidInvoice::where('kid_id', $id)->get();


            $activeTab = request('active_tab', 'info');

            return view('backend.center-management.students.continue_info', compact('kid' ,'teachers', 'classrooms','groups', 'kidAttendances',
             'combinedData', 'activeTab','invoiceTypes', 'invoices', 'notes','attendanceRate', 'presentCount', 'absentCount', 'holidaysCount'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function filterSearch(Request $request)
    {
        $search = $request->q;
        $rooms = $request->rooms;
        $status = $request->status;

        $query = Kid::forNursery();

        if ($search) {
            $query->where('name', 'LIKE', '%'. $search . '%');
        }

        if ($rooms) {
            $query->where('classroom_id', $rooms);
        }

        if ($status) {
            $query->where('status', $status);
        }

        $kids = $query->with(['parent', 'classroom', 'groups'])->get();

        $html = view('backend.center-management.students.partiale.tr', compact('kids'))->render();

        return response()->json(['success' => true, 'html' => $html]);
    }



    public function saveRecord(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add kid')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'birth_date' => 'required',
                'religion' => 'nullable|string',
                'gender' => 'nullable|string',
                'status' => 'nullable|string'
            ]);

            $nursery_id = auth('admin')->user()->nursery_id;

            DB::beginTransaction();

            try {
                $Kid = new Kid;
                $Kid->name = $validatedData['name'];
                $Kid->birth_date = Carbon::createFromFormat('m/d/Y', $validatedData['birth_date'])->format('Y-m-d');
                $Kid->religion = $validatedData['religion'];
                $Kid->gender = $validatedData['gender'];
                $Kid->status = $validatedData['status'] ?? null;
                $Kid->nursery_id = $nursery_id;
                $Kid->save();

                $kid_id = $Kid->id;
                $this->markAttendanceForHolidays($kid_id);
                DB::commit();

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->route('kidProfile', $Kid->id);
            } catch (ValidationException $e) {
                toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());

                return redirect()->back()->withErrors($e->errors())->withInput();
            } catch (\Exception $e) {
                DB::rollback();

                toastr()->escapeHtml(false)->addError(trans('message.failed'));

                return redirect()->back();
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }


    public function updateRecord(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
                'birth_date' => 'required',
                'religion' => 'nullable|string',
                'gender' => 'nullable|string',
                'status' => 'nullable|string'
            ]);


            DB::beginTransaction();

            try {
                $Kid = Kid::findOrFail($request->id);
                $Kid->name = $validatedData['name'];
                $Kid->birth_date = Carbon::createFromFormat('m/d/Y', $validatedData['birth_date'])->format('Y-m-d');
                $Kid->religion = $validatedData['religion'];
                $Kid->gender = $validatedData['gender'];
                $Kid->status = $validatedData['status'] ?? null;
                $Kid->save();

                DB::commit();

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            } catch (ValidationException $e) {
                toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());

                return redirect()->back()->withErrors($e->errors())->withInput();
            } catch (\Exception $e) {
                DB::rollback();

                toastr()->escapeHtml(false)->addError(trans('message.failed'));

                return redirect()->back();
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function updateImage(Request $request, $id)
    {
        $kid = Kid::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'upload/kid/' . $filename;
            $file->move(public_path('upload/kid'), $filename);

            $kid->image = $filePath;
            $kid->save();

            return response()->json(['success' => true, 'image_url' => url($filePath)]);
        }

        return response()->json(['success' => false]);
    }


    public function updateBasicInformation(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
            //dd($request->all());
        try {
            $validatedData = $request->validate([
                'classroom_id' => 'nullable|exists:classrooms,id',
                'group' => 'nullable|array',
                'name' => 'required|string',
                'birth_date' => 'nullable',
                'religion' => 'nullable|string',
                'gender' => 'nullable|string',
                'status' => 'nullable|string',
                'address' => 'nullable|string',
            ]);

            $Kid = Kid::findOrFail($request->id);
            $Kid->name = $validatedData['name'];
            $Kid->birth_date =  Carbon::createFromFormat('m/d/Y', $validatedData['birth_date'])->format('Y-m-d');
            $Kid->religion = $validatedData['religion']?? null;
            $Kid->gender = $validatedData['gender']?? null;
            $Kid->classroom_id = $validatedData['classroom_id']?? null;
            $Kid->address = $validatedData['address']?? null;
            $Kid->status = $validatedData['status'] ;
            $Kid->save();

            $Kid->save();

            $Kid->groups()->sync($request->input('group', []));

            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->route('kidProfile', $Kid->id);
        } catch (ValidationException $e) {
            // Handle validation errors
            toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . $e->getMessage());
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            // Handle other exceptions
            DB::rollback();
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }
        }else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function updateMedication(Request $request)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
            //dd($request->all());
            try {
                $validatedData = $request->validate([
                    'blood_type' => 'nullable|string',
                    'medication' => 'nullable|string',
                    'allergies' => 'nullable|string',
                    'name_of_emergency' => 'nullable|string',
                    'number_of_emergency' => 'nullable|string',
                ]);

                $kidMedication = Kid::findOrFail($request->id);

                $kidMedication->blood_type = $validatedData['blood_type'] ;
                $kidMedication->medication = $validatedData['medication'] ;
                $kidMedication->allergies = $validatedData['allergies'] ;
                $kidMedication->name_of_emergency = $validatedData['name_of_emergency'] ;
                $kidMedication->number_of_emergency = $validatedData['number_of_emergency'] ;
                $kidMedication->save();

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->route('kidProfile', $kidMedication->id);
            } catch (ValidationException $e) {
                toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . ' ' . $e->getMessage());

                return redirect()->back()->withErrors($e->errors())->withInput();
            } catch (\Exception $e) {
                toastr()->escapeHtml(false)->addError(trans('message.failed'));

                return redirect()->back();
            }
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

   	public function updateParentinfo(Request $request)
    {
        if (!Auth::guard('admin')->user()->can('edit kid')) {
            return abort(403, 'Unauthorized action.');
        }

        try {
            $validatedData = $request->validate([
                'father_name'           => 'required|string',
                'father_phone_number'   => 'nullable|string|regex:/^\d+$/',
                'father_email'          => 'nullable|email',
                'mother_name'           => 'nullable|string',
                'mother_phone_number'   => 'nullable|string|regex:/^\d+$/',
                'mother_email'          => 'nullable|email',
                'kid_id'                => 'required|exists:kids,id',
                'pickup_phone_number'   => 'nullable|string|regex:/^\d+$/',
                'pickup_name'           => 'nullable|string',
                'pickup_relation'       => 'nullable|string',
                'pickup_email'          => 'nullable|email',
            ]);

            $nursery_id = Auth::guard('admin')->user()->nursery_id;

            // Prepare update values
            $updateValues = [
                'father_name'          => $validatedData['father_name'],
                'father_phone_number'  => $validatedData['father_phone_number'] ?? null,
                'father_email'         => $validatedData['father_email'] ?? null,
                'mother_name'          => $validatedData['mother_name'] ?? null,
                'mother_phone_number'  => $validatedData['mother_phone_number'] ?? null,
                'mother_email'         => $validatedData['mother_email'] ?? null,
                'pickup_name'          => $validatedData['pickup_name'] ?? null,
                'pickup_phone_number'  => $validatedData['pickup_phone_number'] ?? null,
                'pickup_relation'      => $validatedData['pickup_relation'] ?? null,
                'pickup_email'         => $validatedData['pickup_email'] ?? null,
            ];

            // Step 1: Find existing parent by father phone
            $Parent = null;

            if (!empty($validatedData['father_phone_number'])) {
                $Parent = Parents::where('nursery_id', $nursery_id)
                    ->where('father_phone_number', $validatedData['father_phone_number'])
                    ->first();
            }

            // Step 2: If not found, fallback to mother phone
            if (!$Parent && !empty($validatedData['mother_phone_number'])) {
                $Parent = Parents::where('nursery_id', $nursery_id)
                    ->where('mother_phone_number', $validatedData['mother_phone_number'])
                    ->first();
            }

            // Step 3: Create or update parent
            if ($Parent) {
                $Parent->update($updateValues);
            } else {
                $Parent = Parents::create(array_merge($updateValues, [
                    'nursery_id' => $nursery_id,
                ]));
            }

            // Step 4: Associate parent with kid
            $Kid = Kid::findOrFail($validatedData['kid_id']);
            $Kid->parent_id = $Parent->id;
            $Kid->save();

            toastr()->closeButton()->addSuccess(trans('message.success'));
            return redirect()->route('kidProfile', $Kid->id);

        } catch (ValidationException $e) {
            toastr()->escapeHtml(false)->addError(trans('validation.Validation_failed') . ' ' . $e->getMessage());
            return redirect()->back()->withErrors($e->errors())->withInput();
        } catch (\Exception $e) {
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }
    }




    public function deleteRecord(Request $request)
    {
        if ( Auth::guard('admin')->user()->can('delete kid')) {
        try {
            $kid = Kid::findOrFail($request->id);
            $parentId = $kid->parent_id;

            $kid->delete(); // Delete the kid

            // Check if this parent has no more kids
            $otherKidsCount = Kid::where('parent_id', $parentId)->count();

            if ($otherKidsCount === 0) {
                // No more kids for this parent, delete parent
                \App\Models\Parents::where('id', $parentId)->delete();
            }

            toastr()->closeButton()->addSuccess(trans('message.delete'));

            return redirect()->back();
        } catch (\Exception $e) {
            toastr()->escapeHtml(false)->addError(trans('message.failed'));

            return redirect()->back();
        }
        }
        else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function updateStatus($id)
    {
        if (Auth::guard('admin')->user()->can('edit kid')) {
        $item = Kid::findOrFail($id);
        if (!$item) {
            return redirect()->back()->with('error', trans('message.failed'));
        }

        $newStatus = $item->status === 'active' ? 'unactive' : 'active';
        $item->update(['status' => $newStatus]);

        return redirect()->back()->with('success', trans('message.success'));
        }
        else {

            return abort(403, 'Unauthorized action.');
        }
    }

    public function export()
    {
        $nurseryId = Auth::guard('admin')->user()->nursery_id;
        return Excel::download(new KidsExport($nurseryId), 'Kids.xlsx');
    }

    public function deleteSelected(Request $request)
    {
        $ids = $request->input('ids');

            if (is_array($ids)) {

               $parentIds = Kid::whereIn('id', $ids)->pluck('parent_id')->unique();

        // Step 2: Delete the selected kids
        Kid::whereIn('id', $ids)->delete();

        // Step 3: Loop through each parent and delete if no kids remain
        foreach ($parentIds as $parentId) {
            $remainingKids = Kid::where('parent_id', $parentId)->count();
            if ($remainingKids === 0) {
                \App\Models\Parents::where('id', $parentId)->delete();
            }
        }

            return response()->json(['success' => 'Kids deleted successfully.']);
        }

        return response()->json(['error' => 'Invalid request.'], 400);
    }


   public function markAttendanceForHolidays($kid_id)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $holidays = Holiday::where('nursery_id',$nursery_id)->where('start_date','>=',now())->get();
        $markHolidays = MarkHoliday::where('nursery_id',$nursery_id)->where('date','>=',now())->get();
        if ($holidays->isEmpty()) {
            return;
        }

        foreach ($holidays as $holiday) {
            $startHoliday = Carbon::parse($holiday->start_date);
            $endHoliday = Carbon::parse($holiday->end_date);

            for ($date = $startHoliday; $date->lte($endHoliday); $date->addDay()) {
                KidAttendance::create([
                    'type' => 'holiday',
                    'date' => $date->format('Y-m-d'),
                    'kid_id' => $kid_id
                ]);
            }
        }

        foreach ($markHolidays as $holiday) {
            $date = Carbon::parse($holiday->date);
                KidAttendance::create([
                    'type' => 'holiday',
                    'date' => $date->format('Y-m-d'),
                    'kid_id' => $kid_id
                ]);

        }
    }



}
