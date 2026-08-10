<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use App\TripSeat;
use App\OrderSeat;
use Carbon\Carbon;
use App\Trip;
use App\Order;

class Voidrefno extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'void:changestatus';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'this is made for change the status of refno that exceed that 180 min into "canceled" to be expired';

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

        $orders = Order::where('status','pending')->where('payment','Kiosk Online')->get();
        $now = Carbon::now();

        foreach($orders as $order){
            $paytancreated = Carbon::parse($order->created_at);
            if($paytancreated->diffInMinutes($now) > 120){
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
                $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
                 'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
                ]);
                $r = json_decode($authrequest->getBody());
                $session_token = $r->token;
                $orderreg = Http::post('https://accept.paymobsolutions.com/api/acceptance/void_refund/void?token='.$session_token, [
                    'transaction_id' => $order->ref_number,
                ]);
            }
        }

    }
}
