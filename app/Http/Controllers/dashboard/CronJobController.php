<?php

namespace App\Http\Controllers\dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Nursery;
use App\Notifications\EndDateReminder;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NurseryEndDateNotification;
use App\Models\Kid;
use App\Models\KidAttendance;
use App\Models\Teacher;
use App\Models\TeacherAttendance;

class CronJobController extends Controller
{
    public function nurseryUpdateStatus()
    {
        $today = today();

        $nurseries = Nursery::whereDate('end_date','<=', $today)
            ->where('status', 'active')
            ->get();

        foreach ($nurseries as $nursery) {
            $nursery->status = 'inactive';
            $nursery->save();
        }
        $upcomingEndDateNurseries = Nursery::whereDate('end_date', $today->copy()->addDays(2))->get();

        //dd($upcomingEndDateNurseries);
        foreach ($upcomingEndDateNurseries as $nursery) {
            $admins = Admin::where('nursery_id', $nursery->id)->get();
            Notification::send($admins, new EndDateReminder($nursery));
        }
    }

    public function markAbsent(){
        $date = Carbon::today();

        $kidsWithoutAttendance = Kid::whereDoesntHave('kidAttendances', function ($query) use ($date) {
            $query->whereDate('date', $date);
        })->get();

        foreach ($kidsWithoutAttendance as $kid) {
            KidAttendance::create([
                'kid_id' => $kid->id,
                'date' => $date,
                'type' => 'Absent',
                'status' => 0,
            ]);
        }


        $teachersWithoutAttendance = Teacher::whereDoesntHave('teacherAttendances', function ($query) use ($date) {
            $query->whereDate('date', $date);
        })->get();

        foreach ($teachersWithoutAttendance as $teacher) {
            TeacherAttendance::create([
                'teacher_id' => $teacher->id,
                'date' => $date,
                'type' => 'Absent',
            ]);
        }


    }

}
