<?php

namespace App\Console\Commands;

use App\Http\Resources\ReservationResource;
use Illuminate\Console\Command;

class DeleteReservation extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-reservation';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        ReservationResource::deleteOldReservations();
    }
}
