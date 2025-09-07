<?php

namespace App\Http\Controllers\dashboard\tools;

use App\Http\Controllers\Controller;
use App\Models\Classroom;
use App\Models\Kid;
use App\Models\Nursery;
use App\Models\Teacher;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CertificateController extends Controller
{
    public function students(){
        return view('backend.tools.certification.students.index');
    }

    public function teachers(){
        return view('backend.tools.certification.teachers.index');
    }

    public function makeStudent(Request $request, $template)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $nursery = Nursery::findOrFail($nursery_id);
        $classrooms = Classroom::select('name', 'id', 'nursery_id', 'status')->where('nursery_id', $nursery_id)->get();

        return view('backend.tools.certification.students.create', compact('classrooms', 'template'));
    }


    public function generateStudent(Request $request)
    {
        $file = $request->file('logo');
        $logoPath = null;
        $template = $request->template;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/certification/'), $file_name);
            $logoPath = 'upload/certification/' . $file_name;
        }

        $data = [
            'student' => Kid::find($request->kid_id)->name,
            'classroom' => Classroom::find($request->class_room_id)->name,
            'date' => $request->date,
            'bloodGroup' => $request->bloodGroup,
            'signature' => $request->signature,
            'logoData' => $logoPath,
        ];

        $pdf = PDF::loadView("backend.tools.certification.students.{$template}", $data);

        return $pdf->download("certificate_{$template}.pdf");
    }

    public function makeTeacher(Request $request, $template)
    {
        $nursery_id = Auth::guard('admin')->user()->nursery_id;
        $nursery = Nursery::findOrFail($nursery_id);


        return view('backend.tools.certification.teachers.create', compact('template'));
    }


    public function generateTeacher(Request $request)
    {
        $file = $request->file('logo');
        $logoPath = null;
        $template = $request->template;
        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $file_name = hexdec(uniqid()) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('upload/certification/'), $file_name);
            $logoPath = 'upload/certification/' . $file_name;
        }

        $data = [
            'teacher' =>$request->name,
            'date' => $request->date,
            'signature' => $request->signature,
            'logoData' => $logoPath,
        ];

        $pdf = PDF::loadView("backend.tools.certification.teachers.{$template}", $data);

        return $pdf->download("certificate_{$template}.pdf");
    }

}
