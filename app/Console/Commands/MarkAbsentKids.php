<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Kid;
use App\Models\KidAttendance;
use Illuminate\Console\Command;

class MarkAbsentKids extends Command
{
    protected $signature = 'attendance:mark-absent-kids';

    protected $description = 'Automatically mark kids as absent if they have not checked in by a certain time.';

    public function handle()
    {
        $timeLimit = Carbon::now()->startOfDay()->addHours(12); 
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

        $this->info('Absent status updated for kids who have not checked in.');
    }
}
