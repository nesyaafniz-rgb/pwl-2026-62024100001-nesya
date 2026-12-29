<?php

namespace Database\Seeders;

use App\Models\Queue;
use App\Models\Registration;
use Illuminate\Database\Seeder;

class QueueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $counters = [];

        $registrations = Registration::doesntHave('queue')
            ->orderBy('registration_date')
            ->orderBy('id')
            ->get();

        foreach ($registrations as $registration) {
            $date = $registration->registration_date;
            $counters[$date] = ($counters[$date] ?? 0) + 1;

            $queue = new Queue([
                'registration_id' => $registration->id,
                'queue_number' => $counters[$date],
                'status' => $registration->status,
            ]);

            $queue->created_at = $date;
            $queue->updated_at = $date;
            $queue->save();
        }
    }
}