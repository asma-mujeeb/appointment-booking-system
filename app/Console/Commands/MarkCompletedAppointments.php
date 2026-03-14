<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use Illuminate\Console\Command;

class MarkCompletedAppointments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'appointments:mark-completed';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Mark approved appointments that have passed as completed';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Appointment::where('status', 'approved')
            ->where('date', '<', today())
            ->update(['status' => 'completed']);

        $this->info("Marked {$count} appointments as completed.");
    }
}
