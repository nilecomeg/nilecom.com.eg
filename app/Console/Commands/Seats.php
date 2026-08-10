<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\TripSeat;
use App\OrderSeat;
use Carbon\Carbon;
use App\Trip;
use App\Order;

class Seats extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:seats';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this is made to change the number of available seats';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $trips = Trip::all();
        foreach($trips as $trip){
            $seats = TripSeat::where('trip_id',$trip->id)->where('status','canbepicked')->count();
            Trip::where('id',$trip->id)->update(['persons'=> $seats]); 
        }

    }
}
