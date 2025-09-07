<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Teacher;
use Illuminate\Console\Command;
use App\Models\TeacherAttendance;

class MarkAbsentTeachers extends Command
{
   
    protected $signature = 'attendance:mark-absent-teachers';

    protected $description = 'Automatically mark teachers as absent if they have not checked in by a certain time.';

    public function handle()
    {
        $timeLimit = Carbon::now()->startOfDay()->addHours(12); 
        $date = Carbon::today();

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

        $this->info('Absent status updated for teachers who have not checked in.');
    }
}
