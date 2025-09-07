<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use App\Models\AssessmentCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AssessmentCategoryController extends Controller
{
    public function index(){
        if (Auth::guard('admin')->user()->can('access assessments')) {

            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            $assessmentsCategories = AssessmentCategory::where('nursery_id',$nursery_id)->get();

            return view('backend.assessments_categories.index',compact('assessmentsCategories'));

        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function store(Request $request)
    {
        if (Auth::guard('admin')->user()->can('add assessments')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
            ]);
            $nursery_id = Auth::guard('admin')->user()->nursery_id;
            if ($validatedData) {
                $date = $request->all();
                $date['nursery_id'] = $nursery_id ;
                AssessmentCategory::create($date);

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
        if (Auth::guard('admin')->user()->can('edit assessments')) {
            $validatedData = $request->validate([
                'name' => 'required|string',
            ]);
            $AssessmentCategory = AssessmentCategory::findOrFail($id);
            if ($validatedData) {
                $date = $request->all();
                $AssessmentCategory->update($date);

                toastr()->closeButton()->addSuccess(trans('message.success'));

                return redirect()->back();
            }
            toastr()->escapeHtml(false)->addError(trans('message.failed'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }

    public function destroy(Request $request,$id)
    {
        if (Auth::guard('admin')->user()->can('delete assessments')) {
            $AssessmentCategory = AssessmentCategory::findOrFail($id);
            $AssessmentCategory->delete();
            toastr()->closeButton()->addSuccess(trans('message.delete'));
            return redirect()->back();
        } else {
            return abort(403, 'Unauthorized action.');
        }
    }
}
