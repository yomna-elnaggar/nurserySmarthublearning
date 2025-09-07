<?php

namespace App\Http\Controllers\dashboard\teacher;

use Carbon\Carbon;
use App\Models\Group;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class TeacherInfoController extends Controller
{

    public function update(Request $request, $id)
    {
        if (Auth::guard('admin')->user()->can('edit teacher')) {
            // dd($request->all());
            try {
        $teacher = Teacher::findOrFail($id);

        $request->validate([
            'name' => 'nullable|string|max:255',
            'gender' => 'nullable|string',
            'birth_date' => 'nullable',
            'status' => 'nullable|string',
            'phone_number' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
            'class_room' => 'nullable|array',
            'group' => 'nullable|array',
            'subjects' => 'nullable|array',
        ]);

        
        $teacher->name = $request->input('name');
        $teacher->gender = $request->input('gender');
        $teacher->birth_date = Carbon::createFromFormat('m/d/Y', $request->birth_date)->format('Y-m-d');
        $teacher->status = $request->input('status');
        $teacher->phone_number = $request->input('phone_number');
        $teacher->email = $request->input('email');
        $teacher->adderss = $request->input('adderss');
        $teacher->save();

        $teacher->classrooms()->sync($request->input('class_room', []));
        $teacher->groups()->sync($request->input('group', []));
        $teacher->subjects()->sync($request->input('subjects', []));

        return redirect()->route('teacherProfile', $teacher->id)->with('success', 'Teacher information updated successfully.');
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

    public function updateImage(Request $request, $id)
    {
        $teacher = Teacher::findOrFail($id);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '.' . $file->getClientOriginalExtension();
            $filePath = 'upload/teacher/' . $filename;
            $file->move(public_path('upload/teacher'), $filename);

            // // Delete the old image if it exists
            // if ($kid->image && file_exists(public_path($kid->image))) {
            //     unlink(public_path($kid->image));
            // }

            // Update the kid's image path
            $teacher->image = $filePath;
            $teacher->save();

            return response()->json(['success' => true, 'image_url' => url($filePath)]);
        }

        return response()->json(['success' => false]);
    }
}
