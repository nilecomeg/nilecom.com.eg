<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\TripSeat;
use App\OrderSeat;
use Carbon\Carbon;
use App\Trip;
use App\Order;

class Deletetempres extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tempreservation:deletetemp';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this is made for deleting temp reservations in case it takes more than 15 min without checkout';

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
      $orders = Order::where('status','pending')->where('payment','Visa Online')->orWhere('payment', null)->get();
      foreach($orders as $order){
        $tempcreated = Carbon::parse($order->created_at);
        $now = Carbon::now();
        if($tempcreated->diffInMinutes($now) > 15){
            Order::where('id',$order->id)->update(['status'=>'canceled']);
            $seats = OrderSeat::where('order_id',$order->id)->get();
            $persons = 0;
            $old = $order->persons;
            foreach($seats as $seat){
                TripSeat::where('id',$seat->seat_id)->update(['status'=>'canbepicked']);
                $persons++;
            }
            $new = $persons + $old;
            
            Trip::where('id',$order->trip_id)->update(['persons'=> $new]);  
        }
      }
    }
}
