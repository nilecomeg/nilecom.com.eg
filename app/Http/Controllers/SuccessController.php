<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use App\TicketReservation;
use App\PromoCode;
use App\TripBus;
use App\Paytrans;
use App\Tempreservation;
use App\TripPickUp;
use Auth;
use Session;
use App\Order;
use App\OrderSeat;
use DB;
use App\Trip;
use App\TripSeat;
use App\User;
use App\Bus;

class SuccessController extends Controller
{

    /**
     * Create a new controller instance.
     *
     * @return void
     */
     public function __construct()
    {
        $this->middleware('auth');
    }


    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
       return view('site.pages.success.index');
    }


    public function kioskstatus($id)
    {   
        $order = Order::find($id);
        $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
         'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
        ]);
        $r = json_decode($authrequest->getBody());
        $session_token = $r->token;
        $orderreg = Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders', [
           'auth_token' => $session_token,
           'delivery_needed' => 'false',
           'amount_cents' =>  Session::get('finalprice')*100,
           'currency' => 'EGP',
           'items' => [],
        ]);
        $r2 = json_decode($orderreg->getBody());
        $kioskpaymentkey = Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
          'auth_token' => $session_token,
          'amount_cents' =>  $order->total*100,
          'expiration' => '10800000',
          'order_id' => $r2->id,
          'billing_data' => [
            'apartment' => 'NA',
            'email' => Auth::user()->email,
            'floor' => 'NA',
            'first_name' => Auth::user()->name,
            'street' => 'NA',
            'building' => 'NA',
            'phone_number' => Auth::user()->mobile,
            'shipping_method' => 'NA',
            'postal_code' => 'NA',
            'city' => 'NA',
            'country' => 'NA',
            'last_name' => Auth::user()->name,
            'state' => 'NA',
          ],
          'currency' => 'EGP',
          'integration_id' => '106829',
          'lock_order_when_paid' => 'True',
      ]);
      $r3 = json_decode($kioskpaymentkey->getBody());
      $orderreg = Http::post('https://accept.paymobsolutions.com/api/acceptance/payments/pay', [
        'source' => [
          'identifier' => 'AGGREGATOR',
          'subtype' => 'AGGREGATOR',
        ],
        'payment_token' => $r3->token
      ]);
      $r4 = json_decode($orderreg->getBody());
      $trnxid= $r4->id;
      $refno = $r4->data->bill_reference;

      if($r4->pending == 1){
        Order::where('id',$id)->update(['status'=>'pending','payment'=>'Kiosk Online','ref_number'=>$refno]);
      }
      return view('site.pages.success.index',compact('refno'));
  }


    public function cardstatus(Request $request)
    {
       $weacceptpaymentid = $request['id'];
       $status = $request['txn_response_code'];
       $pending = $request['pending'];
       $paymentmethod = $request['source_data_type'];
       $amount= $request['amount_cents']/100;
       if (Auth::check()) {
       $order = Order::where('user_id',Auth::user()->id)->orderBy('created_at','desc')->first();
           if($status === 'APPROVED' && $pending === 'false'){
               $cardstatus = 'done';
               Order::where('id',$order->id)->update(['status'=>'confirmed','payment'=>'Visa Online']);
            }else{
                $cardstatus = 'ERROR';
                $seats = OrderSeat::where('order_id',$order->id)->get();
                foreach($seats as $seat){
                    TripSeat::where('id',$seat->seat_id)->update(['status'=>'canbepicked']);
                }
                Order::where('id',$order->id)->update(['status'=>'canceled']);
           }
           return view('site.pages.success.card', compact('cardstatus','order'));
       }else{
           $cardstatus = 'ERROR';
           return view('site.pages.success.card', compact('cardstatus'));
       }
       
    }

    public function kioskresponse(Request $request)
        {

          $hmac= $request['hmac'];
          $jsonarray = $request['obj'];

          if($jsonarray['error_occured'] == null){
            $jsonarray['error_occured'] = "false";
          }elseif($jsonarray['error_occured'] == 1){
            $jsonarray['error_occured'] = "true";
          }

          if($jsonarray['has_parent_transaction'] == null){
            $jsonarray['has_parent_transaction'] = "false";
          }elseif($jsonarray['has_parent_transaction'] == 1){
            $jsonarray['has_parent_transaction'] = "true";
          }

          if($jsonarray['is_3d_secure'] == null){
            $jsonarray['is_3d_secure'] = "false";
          }elseif($jsonarray['is_3d_secure'] == 1){
            $jsonarray['is_3d_secure'] = "true";
          }

          if($jsonarray['is_auth'] == null){
            $jsonarray['is_auth'] = "false";
          }elseif($jsonarray['is_auth'] == 1){
            $jsonarray['is_auth'] = "true";
          }

          if($jsonarray['is_capture'] == null){
            $jsonarray['is_capture'] = "false";
          }elseif($jsonarray['is_capture'] == 1){
            $jsonarray['is_capture'] = "true";
          }

          if($jsonarray['is_refunded'] == null){
            $jsonarray['is_refunded'] = "false";
          }elseif($jsonarray['is_refunded'] == 1){
            $jsonarray['is_refunded'] = "true";
          }

          if($jsonarray['is_standalone_payment'] == null){
            $jsonarray['is_standalone_payment'] = "false";
          }elseif($jsonarray['is_standalone_payment'] == 1){
            $jsonarray['is_standalone_payment'] = "true";
          }

          if($jsonarray['is_voided'] == null){
            $jsonarray['is_voided'] = "false";
          }elseif($jsonarray['is_voided'] == 1){
            $jsonarray['is_voided'] = "true";
          }

          if($jsonarray['pending'] == null){
            $jsonarray['pending'] = "false";
          }elseif($jsonarray['pending'] == 1){
            $jsonarray['pending'] = "true";
          }

          if($jsonarray['success'] == null){
            $jsonarray['success'] = "false";
          }elseif($jsonarray['success'] == 1){
            $jsonarray['success'] = "true";
          }

          $concatenatedhmac= $jsonarray['amount_cents'].$jsonarray['created_at'].$jsonarray['currency'].$jsonarray['error_occured'].$jsonarray['has_parent_transaction']
         .$jsonarray['id'].$jsonarray['integration_id'].$jsonarray['is_3d_secure'].$jsonarray['is_auth'].$jsonarray['is_capture'].$jsonarray['is_refunded']
         .$jsonarray['is_standalone_payment'].$jsonarray['is_voided'].$jsonarray['order']['id'].$jsonarray['owner']
         .$jsonarray['pending'].$jsonarray['source_data']['pan'].$jsonarray['source_data']['sub_type'].$jsonarray['source_data']['type'].$jsonarray['success'];

         $newmac = hash_hmac('sha512', $concatenatedhmac, '6BFF8E9AC3CEF5A034566684BABC06E4');
            if($newmac === $hmac){
             // Search for ticket res id
             $paytans = Order::where('ref_number', $jsonarray['id'])->first();
             if($jsonarray['success'] == "true"){
               $paytans->status = "confirmed";
               $paytans->save();
                
             }else{
               $paytans->status = "canceled";
               $paytans->save();
             }
           }

        }

    public function cardresponse(Request $request)
    {
      $hmac= $request['hmac'];
      $jsonarray = $request['obj'];

      if($jsonarray['error_occured'] == null){
        $jsonarray['error_occured'] = "false";
      }elseif($jsonarray['error_occured'] == 1){
        $jsonarray['error_occured'] = "true";
      }

      if($jsonarray['has_parent_transaction'] == null){
        $jsonarray['has_parent_transaction'] = "false";
      }elseif($jsonarray['has_parent_transaction'] == 1){
        $jsonarray['has_parent_transaction'] = "true";
      }

      if($jsonarray['is_3d_secure'] == null){
        $jsonarray['is_3d_secure'] = "false";
      }elseif($jsonarray['is_3d_secure'] == 1){
        $jsonarray['is_3d_secure'] = "true";
      }

      if($jsonarray['is_auth'] == null){
        $jsonarray['is_auth'] = "false";
      }elseif($jsonarray['is_auth'] == 1){
        $jsonarray['is_auth'] = "true";
      }

      if($jsonarray['is_capture'] == null){
        $jsonarray['is_capture'] = "false";
      }elseif($jsonarray['is_capture'] == 1){
        $jsonarray['is_capture'] = "true";
      }

      if($jsonarray['is_refunded'] == null){
        $jsonarray['is_refunded'] = "false";
      }elseif($jsonarray['is_refunded'] == 1){
        $jsonarray['is_refunded'] = "true";
      }

      if($jsonarray['is_standalone_payment'] == null){
        $jsonarray['is_standalone_payment'] = "false";
      }elseif($jsonarray['is_standalone_payment'] == 1){
        $jsonarray['is_standalone_payment'] = "true";
      }

      if($jsonarray['is_voided'] == null){
        $jsonarray['is_voided'] = "false";
      }elseif($jsonarray['is_voided'] == 1){
        $jsonarray['is_voided'] = "true";
      }

      if($jsonarray['pending'] == null){
        $jsonarray['pending'] = "false";
      }elseif($jsonarray['pending'] == 1){
        $jsonarray['pending'] = "true";
      }

      if($jsonarray['success'] == null){
        $jsonarray['success'] = "false";
      }elseif($jsonarray['success'] == 1){
        $jsonarray['success'] = "true";
      }

      $concatenatedhmac= $jsonarray['amount_cents'].$jsonarray['created_at'].$jsonarray['currency'].$jsonarray['error_occured'].$jsonarray['has_parent_transaction']
     .$jsonarray['id'].$jsonarray['integration_id'].$jsonarray['is_3d_secure'].$jsonarray['is_auth'].$jsonarray['is_capture'].$jsonarray['is_refunded']
     .$jsonarray['is_standalone_payment'].$jsonarray['is_voided'].$jsonarray['order']['id'].$jsonarray['owner']
     .$jsonarray['pending'].$jsonarray['source_data']['pan'].$jsonarray['source_data']['sub_type'].$jsonarray['source_data']['type'].$jsonarray['success'];

     $newmac = hash_hmac('sha512', $concatenatedhmac, '6BFF8E9AC3CEF5A034566684BABC06E4');

        if($newmac === $hmac){
         if($jsonarray['success'] == "true"){
            
           // create ticket reservation
           $ticketpayment = new TicketReservation;
           $ticketpayment->reserve_date = date("Y-m-d");
           $ticketpayment->onlineUser_id = $jsonarray['order']['shipping_data']['apartment'];
           $ticketpayment->status = '0';
           $ticketpayment->save();

           // saving payment detials
           $paytrans = new Paytrans;
           $paytrans->ticket_res_id = $ticketpayment->id;
           $paytrans->payment_id = "3";
           $paytrans->status = "1";
           $paytrans->pb_trnx_id = $jsonarray['id'];
           $paytrans->save();

           // put paytrans_id in ticket reservation
           $ticketpayment->payment_trans_id = $paytrans->id;
           $ticketpayment->save();
           
            
            
         }else{
         }
       }
    }


}
