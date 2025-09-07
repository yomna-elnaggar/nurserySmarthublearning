<?php

namespace App\Http\Controllers\Api\teacherApp;

use App\Models\Kid;
use App\Models\Classroom;
use Illuminate\Http\Request;
use App\Models\KidAttendance;
use App\Http\Controllers\Controller;

class KidAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $teacher = auth()->user();
        $nursery_id =  $teacher->nursery_id;
        $classrooms = $teacher->classrooms()->get()->makeHidden('pivot')->where('status', 'active');
        $classroomData = [];

        foreach ($classrooms as $classroom) {
            $kidCount = $classroom->kids->where('status', 'active')->count();
            $classroomData[] = [
                'name' => $classroom->name,
                'id' => $classroom->id,
                'image' => url('storage/'. $classroom->image),
                'kidCount' => $kidCount
            ];
        }

        $success['code'] = 200;
        $success['status'] = true;
        $success['data'] =  $classroomData;
        $success['message'] = 'success';

        return response()->json($success, 200);
    }

    public function KidAttendance(Request $request)
    {
        $teacher = auth()->user();
        $classroom_id = $request->classroom_id;
        $date = $request->date;

        $classroom = Classroom::find($classroom_id);
        if (!$classroom) {
            return response()->json([
                'code' => 404,
                'status' => false,
                'message' => 'Classroom not found',
            ], 404);
        }

        $kidClassrooms = $classroom->kids->where('status', 'active');

        if (!$date) {
            return response()->json([
                'code' => 400,
                'status' => false,
                'message' => 'Date is required',
            ], 400);
        }

        $kidClassroomsData = $kidClassrooms->map(function ($kidClassroom) use ($date) {
            $kidAttendance = $kidClassroom->kidAttendances->where('date', $date)->first();
            return [
                'kid_name' => $kidClassroom->name,
                'kid_id' => $kidClassroom->id,
                'kid_image' => url($kidClassroom->image),
                'attendance_type' => $kidAttendance ? $kidAttendance->type : 'Absent',
                'classroom' => $kidClassroom->classroom->name,
            ];
        });

        $success = [
            'code' => 200,
            'status' => true,
            'data' => $kidClassroomsData,
            'message' => 'Success',
        ];

        return response()->json($success, 200);
    }
  public function store(Request $request)
  {
      $request->validate([
          'date' => 'required|date',
          'classroom_id' => 'required|exists:classrooms,id',
      ]);

      $date = $request->input('date');
      $classroom_id = $request->input('classroom_id');

      $allKidsInClassroom = Kid::where('classroom_id', $classroom_id)->where('status', 'active')->pluck('id')->toArray();

      if (!$request->has('kid_ids')) {
          $kidAttendances = [];
          foreach ($allKidsInClassroom as $kid_id) {
              $attendance = KidAttendance::updateOrCreate(
                  ['kid_id' => $kid_id, 'date' => $date],
                  ['type' => 'Absent']
              );
              $kidAttendances[] = $attendance;
          }

          return response()->json([
              'code' => 200,
              'status' => true,
              'data' => $kidAttendances,
              'message' => 'All kids marked as Absent'
          ], 200);
      }

      $kid_ids = $request->input('kid_ids');
      if (is_string($kid_ids)) {
          $kid_ids = json_decode($kid_ids, true);
      }

      if (!is_array($kid_ids)) {
          return response()->json(['message' => 'Invalid kid_ids format'], 400);
      }

      // Validate that all provided kid_ids exist in the specified classroom
      $validKidIds = Kid::whereIn('id', $kid_ids)
          ->where('classroom_id', $classroom_id)
          ->pluck('id')
          ->toArray();

      if (count($validKidIds) !== count($kid_ids)) {
          return response()->json(['message' => 'Some kid IDs are invalid or do not belong to the specified classroom'], 400);
      }

      // Kids not in the provided list should be marked as absent
      $absentKidIds = array_diff($allKidsInClassroom, $kid_ids);

      $kidAttendances = [];

      // Mark provided kids as Present
      foreach ($validKidIds as $kid_id) {
          $attendance = KidAttendance::updateOrCreate(
              ['kid_id' => $kid_id, 'date' => $date],
              ['type' => 'Present']
          );
          $kidAttendances[] = $attendance;
      }

      // Mark other kids in the classroom as Absent
      foreach ($absentKidIds as $kid_id) {
          $attendance = KidAttendance::updateOrCreate(
              ['kid_id' => $kid_id, 'date' => $date],
              ['type' => 'Absent']
          );
          $kidAttendances[] = $attendance;
      }

      return response()->json([
          'code' => 200,
          'status' => true,
          'data' => $kidAttendances,
          'message' => 'Attendance records updated successfully',
      ], 200);
  }

    
}
