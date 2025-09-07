<?php

namespace App\Http\Controllers\dashboard\subjects;

use App\Http\Controllers\Controller;
use App\Http\Requests\SubjectRequest;
use App\Models\Subject;
use Illuminate\Http\Request;
use App\Traits\UploadSingleImageTrait;
use App\Traits\FilterTrait;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SubjectsController extends Controller
{
    use FilterTrait, UploadSingleImageTrait;

    public function index()
    {
        if (Auth::guard('admin')->user()->can('access subject')) {
            $nursery_id = Auth::guard('admin')->user()->nursery_id;

            $subject = Subject::where('nursery_id',$nursery_id)->paginate(9);

            return view('backend.center-management.subjects.index', compact('subject'));
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(SubjectRequest $request)
    {
        if (Auth::guard('admin')->user()->can('add subject')) {
            $validated = $request->validated();
            // $nursery_id = auth('admin')->user()->nursery_id;
            if ($validated) {
              
                Subject::create([
                    'name' => $request->name,
                    'status' => $request->status,
                    'nursery_id' => Auth::guard('admin')->user()->nursery_id
                ]);

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }

    }
    public function update(SubjectRequest $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit subject')) {
            $subject = Subject::findOrFail($id);
            $validated = $request->validated();
            // $nursery_id = auth('admin')->user()->nursery_id;
            if ($validated) {

                
                $subject->name = $request->name;
                $subject->status = $request->status;
               
                $subject->nursery_id = Auth::guard('admin')->user()->nursery_id;
                $subject->update();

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
        if ($request->ajax()) {
            $req = $request->status;
            $output = $this->filterSubjectsByStatus('subjects', $req,$nursery_id);
            return response()->json($output);
        }

        return view('backend.center-management.subjects.index');
    }

    // === Live Search with Ajax
    public function filterSearch(Request $request)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        if ($request->ajax()) {
            $req = $request->q;
            $output = $this->filterSubjectsBySearch('subjects', $req ,$nursery_id );
            return response()->json($output);
        }

        return view('backend.center-management.subjects.index');
    }



    public function destroy($id)
    {
        if (Auth::guard('admin')->user()->can('delete subject')) {
            $subject = Subject::findOrFail($id);
            // if ($subject->image) {
            //     Storage::disk('public')->delete($subject->image);
            // }
            $subject->delete();
            toastr()->closeButton()->addSuccess(trans('message.delete'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
}
