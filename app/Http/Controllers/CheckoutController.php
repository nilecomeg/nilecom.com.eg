<?php

namespace App\Http\Controllers;

use Auth;
use Illuminate\Http\Request;
use App\Order;


class CheckoutController extends Controller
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
    public function index($id)
    {
      $order = Order::find($id);
        
        
        $client = new \GuzzleHttp\Client();
        $authrequest = $client->request('POST', 'https://accept.paymobsolutions.com/api/auth/tokens', [
             'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
        ]);

       $orderreg = $client->request('POST', 'https://accept.paymobsolutions.com/api/ecommerce/orders', [
           'auth_token' => $authrequest['token'],
           'delivery_needed' => 'false',
           'amount_cents' => '100',
           'currency' => 'EGP',
           'items' => [],
       ]);

         $cardpaymentkey = $client->request('POST', 'https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
             'auth_token' => $authrequest['token'],
             'amount_cents' => '200',
             'expiration' => '300000',
             'order_id' => $orderreg['id'],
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
             'last_name' => Auth::user()->email,
             'state' => 'NA',
             ],
             'currency' => 'EGP',
             'integration_id' => '54531',
             'lock_order_when_paid' => 'True',
         ]);
         
         $key = $cardpaymentkey['token'];
         
        if($order)
        return view('site.pages.cart.index',compact('order','key'));
        else
        return redirect('/');

    }

}
