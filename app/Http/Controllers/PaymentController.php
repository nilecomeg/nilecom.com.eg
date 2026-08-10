<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Fawrypayment;

class PaymentController extends Controller
{

     protected $redirectTo = '/pllease';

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

       return view('user.faq');
    }

    public function fawrypaymentnotification(Request $request)
    {

      $securitykey= "fc2532ed402749f4b506c142549304bd";
      $hashed = $request->FawryRefNo . $request->MerchantRefNo .  $request->OrderStatus. $request->Amount . $securitykey;

      if (md5($hashed) === $request-> MessageSignature) {

        Fawrypayment::create([
            'trip_id' => '1',
            'user_id' => '1',
            'fawryrefno' => $request->FawryRefNo,
            'merchantrefnumber' => $request->MerchantRefNo,
            'orderstatus' => $request->OrderStatus,
            'amount' => "300.00",
        ]);

        return redirect()->route('admin.payment.index');
        if($request-> OrderStatus === "NEW"){
          // store in fawry table
          // Store the amount in this step
        }elseif($request-> OrderStatus === "PAID"){
          // Update the status to paid
        }elseif($request-> OrderStatus === "CANCELED"){
          // update the status to canceled
        }elseif($request-> OrderStatus === "REFUNDED"){
          // Update the status to refunded
        }elseif($request-> OrderStatus === "EXPIRED"){
          // Update the status to expired
        }

      }else {
        return "Please dont play with our urls HAHAHAHAHHAHA";
      }
      // $request-> MerchantRefNo;
      // $request-> FawryRefNo;
      // $request-> OrderStatus;
      // $request-> Amount;
      // return $request-> MessageSignature;
    }
    public function Paymobfirststep(Request $request)
    {

       $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
          'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
      ]);

        $orderreg = Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders', [
            'auth_token' => $authrequest['token'],
            'delivery_needed' => 'false',
            'amount_cents' => '100',
            'currency' => 'EGP',
            'items' => [],
        ]);

          $paymentkey = Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
              'auth_token' => $authrequest['token'],
              'amount_cents' => '200',
              'expiration' => '3600',
              'order_id' => $orderreg['id'],
              'billing_data' => [
                'apartment' => 'NA',
                'email' => 'o.mosad@skapluie.com',
                'floor' => 'NA',
                'first_name' => 'omar',
                'street' => 'NA',
                'building' => 'NA',
                'phone_number' => '01092765944',
                'shipping_method' => 'NA',
                'postal_code' => 'NA',
                'city' => 'NA',
                'country' => 'NA',
                'last_name' => 'mosad',
                'state' => 'NA',
              ],
              'currency' => 'EGP',
              'integration_id' => '106830',
              'lock_order_when_paid' => 'True',
          ]);

        return  $paymentkey['token'];

    }

}
