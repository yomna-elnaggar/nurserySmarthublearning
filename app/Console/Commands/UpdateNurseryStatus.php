<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Nursery;
use Illuminate\Console\Command;
use App\Notifications\EndDateReminder;
use Illuminate\Support\Facades\Notification;
use App\Notifications\NurseryEndDateNotification; // Assuming you have a notification set up

class UpdateNurseryStatus extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'nursery:update-status';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update nursery status to inactive if end date has passed, and send notification two days before end date.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
    
        $today = now();
    
        $nurseries = Nursery::where('end_date', '<=', $today)->where('status', 'active')->get();
        
        foreach ($nurseries as $nursery) {
            $nursery->status = 'inactive';
            $nursery->save();
            $this->info("Nursery {$nursery->name} status updated to inactive.");
        }

        $upcomingEndDateNurseries = Nursery::whereDate('end_date', $today->copy()->addDays(2))->get();

        foreach ($upcomingEndDateNurseries as $nursery) {
            $admins = Admin::where('nursery_id', $nursery->id)->get(); 
            Notification::send($admins, new EndDateReminder($nursery));
            $this->info("Reminder sent for Nursery  {$nursery->name} to admins.");
        }
    
    }
}
