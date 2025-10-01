<?php

// namespace App\Console\Commands;

// use Illuminate\Console\Command;

// class UpdateEventStatus extends Command
// {

//     protected $signature = 'app:update-event-status';


//     protected $description = 'Command description';

//     public function handle()
//     {
    
//     }
// }



namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Event;
use Carbon\Carbon;

class UpdateEventStatus extends Command
{
    protected $signature = 'event:update-status';
    protected $description = 'Update status event berdasarkan tanggal mulai dan selesai';

    public function handle()
    {
        $today = Carbon::today();

        Event::all()->each(function ($event) use ($today) {
            if ($today->lt(Carbon::parse($event->tanggal_mulai_event))) {
                $event->status_event = 'belum mulai';
            } elseif ($today->between(Carbon::parse($event->tanggal_mulai_event), Carbon::parse($event->tanggal_selesai_event))) {
                $event->status_event = 'sedang berlangsung';
            } elseif ($today->gt(Carbon::parse($event->tanggal_selesai_event))) {
                $event->status_event = 'sudah selesai';
            }
            $event->save();
        });

        $this->info('Status event berhasil diperbarui.');
    }
}