<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateStatusPermanentSubscription extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update-status-permanent-subscription';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update the status of permanent subscriptions based on their end date.';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = now();

        $subscriptions = \App\Models\PermanentSubscription::where('end_date', '<=', $today)
            ->where('status', 'active')
            ->get();

        foreach ($subscriptions as $subscription) {
            $subscription->status = 'expired';
            $subscription->save();


            $kid = $subscription->kid;
            if ($kid) {
                $kid->status = 'inactive';
                $kid->save();
            }

            $this->info("Subscription ID {$subscription->id} set to inactive and kid name {$kid->name} also set to inactive.");
        }

        // $upcomingEndDateSubscriptions = \App\Models\PermanentSubscription::whereDate('end_date', $today->copy()->addDays(2))->get();

        // foreach ($upcomingEndDateSubscriptions as $subscription) {
        //     // Assuming you have a notification set up for this
        //     // Notification::send($admins, new EndDateReminder($subscription));
        //     $this->info("Reminder sent for Permanent Subscription ID {$subscription->id}.");
        // }
      	\Log::info("🔁 Cron is working at " . now());
    }
}
