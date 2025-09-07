<?php

namespace App\Http\Controllers\dashboard\foodMenu;

use App\Models\Kid;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Models\KidMedication;
use App\Exports\KidMedicationExport;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Log;

class MedicationController extends Controller
{
    public function index()
    {
        try {
            if (Auth::guard('admin')->user()->can('access medication')) {
                $nursery_id = auth('admin')->user()->nursery_id;
                $classrooms = Classroom::select('name', 'id')->where('nursery_id', $nursery_id)->get();
                $KidMedications = KidMedication::where('nursery_id', $nursery_id)->paginate(9);

                return view('backend.food-menu.medication.index', compact('classrooms', 'KidMedications'));
            } else {
                return abort(403, 'Unauthorized action.');
            }
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@index: ' . $e->getMessage());
            return abort(500, 'Internal Server Error.');
        }
    }

    public function store(Request $request)
    {
        try {
            if (Auth::guard('admin')->user()->can('add medication')) {
                $validatedData = $request->validate([
                    'name' => 'required|string',
                ]);

                $Repeat = json_encode($request->Repeat);

                KidMedication::create([
                    'name' => $request->name,
                    'Repeat' => $Repeat,
                    'dosage' => $request->dosage ?? '-',
                    'comment' => $request->comment,
                    'kid_id' => $request->kid_id,
                    'nursery_id' => Auth::guard('admin')->user()->nursery_id,
                ]);

                toastr()->closeButton()->addSuccess(trans('message.success'));
                return redirect()->back();
            } else {
                return abort(403, 'Unauthorized action.');
            }
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@store: ' . $e->getMessage());
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }
    }

    public function update(Request $request, $id)
    {
        try {
            if (Auth::guard('admin')->user()->can('edit medication')) {
                $validatedData = $request->validate([
                    'name' => 'required|string',
                    'Repeat' => 'nullable|array',
                ]);

                $repeat = json_encode($request->input('Repeat', []));

                $KidMedication = KidMedication::findOrFail($id);
                $KidMedication->update([
                    'name' => $request->name,
                    'repeat' => $repeat,
                    'dosage' => $request->dosage,
                    'comment' => $request->comment,
                    'kid_id' => $request->kid_id,
                ]);

                toastr()->closeButton()->addSuccess(trans('message.success'));
                return redirect()->back();
            } else {
                return abort(403, 'Unauthorized action.');
            }
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@update: ' . $e->getMessage());
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }
    }

    public function destroy(Request $request)
    {
        try {
            if (Auth::guard('admin')->user()->can('delete medication')) {
                $KidMedication = KidMedication::findOrFail($request->id);
                $KidMedication->delete();

                toastr()->closeButton()->addSuccess(trans('message.delete'));
                return redirect()->back();
            } else {
                return abort(403, 'Unauthorized action.');
            }
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@destroy: ' . $e->getMessage());
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        }
    }

    public function classesKid($id)
    {
        try {
            return Kid::where('classroom_id', $id)->pluck('name', 'id');
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@classesKid: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch class kids.'], 500);
        }
    }

    public function search(Request $request)
    {
        try {
            $query = $request->input('q');
            $KidMedications = KidMedication::whereHas('kid', function ($q) use ($query) {
                $q->where('name', 'LIKE', "%{$query}%");
            })->get();

            $classrooms = Classroom::select('name', 'id')->get();

            return view('backend.food-menu.medication.search_results', compact('classrooms', 'KidMedications'));
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@search: ' . $e->getMessage());
            return abort(500, 'Internal Server Error.');
        }
    }

    public function filterRooms(Request $request)
    {
        try {
            $classroomId = $request->input('q');
            $KidMedications = KidMedication::whereHas('kid', function ($q) use ($classroomId) {
                $q->where('classroom_id', $classroomId);
            })->get();

            $classrooms = Classroom::select('name', 'id')->get();

            return view('backend.food-menu.medication.search_results', compact('classrooms', 'KidMedications'));
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@filterRooms: ' . $e->getMessage());
            return abort(500, 'Internal Server Error.');
        }
    }

    public function export()
    {
        try {
           $nurseryId = Auth::guard('admin')->user()->nursery_id;
            return Excel::download(new KidMedicationExport($nurseryId), 'KidMedication.xlsx');
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@export: ' . $e->getMessage());
            return abort(500, 'Internal Server Error.');
        }
    }

    public function deleteSelected(Request $request)
    {
        try {
            $ids = $request->input('ids');
            if (is_array($ids)) {
                KidMedication::whereIn('id', $ids)->delete();
                return response()->json(['success' => 'Kid Medication deleted successfully.']);
            }

            return response()->json(['error' => 'Invalid request.'], 400);
        } catch (\Exception $e) {
            Log::error('Error in MedicationController@deleteSelected: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to delete selected medications.'], 500);
        }
    }
}
