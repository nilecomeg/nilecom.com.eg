<?php

namespace App\Http\Controllers;

use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\Order\SiteOrderRequest;
use Illuminate\Http\Request;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Helpers\UserHelper;
use App\Category;
use App\Children;
use App\Course;
use App\Document;
use App\Code;
use App\Order;
use App\About;
use Auth;
use Carbon;

class HomeController extends Controller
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
        return view('home');
    }

    public function home()
    {
        $count = Cart::count();
        return view('welcome',compact('count'));
    }

    public function dashboard()
    {
        return view('admin.pages.home.home');
    }

    public function checkout($id)
    {
        $order = Order::find($id);
        if($order)
        return view('site.pages.cart.index',compact('order'));
        else
        return redirect('/');
    }
    
    public function profile()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        $courses = Course::where('user_id',Auth::user()->id)->get();
        $documents = Document::where('user_id',Auth::user()->id)->get();
        return view('site.pages.profile.index',compact('categories','about','courses','documents','now'));
    }

    public function lang(Request $request,$locale) {        
        $request->session()->put('locale',$locale);
        return back();
    }

    public function code(Request $request)
    {
        $name = $request->input('code');
        $code = Code::where('name',$name)->where('status',1)->first();
        echo json_encode($code);
    }
    
    public function success($id)
    {
        $order = Order::find($id);
        return view('site.pages.success.index',compact('order'));
    }

    public function book($id)
    {
        $trip = Trip::find($id);
        if($trip != null && $trip->seats != null){
            $stations1 = Station::where('city_id', $trip->city1_id)->get();
            $stations2 = Station::where('city_id', $trip->city2_id)->get();
            if($trip->bus1_id != null && $trip->bus2_id == null){
                $seats = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('status','canbepicked')->count();
                $one = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
                $two = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
                $three = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
                $four = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
                $five = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
                $six = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
                $seven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
                $eight = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
                $nine = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
                $ten = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
                $eleven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
                $twelve = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();

                return view('site.pages.book.index',compact('trip','one','two','three','four','five','six','seven','eight','nine','ten','eleven','twelve','seats','stations1','stations2'));
            }elseif($trip->bus1_id != null && $trip->bus2_id != null){
                $seats = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('status','canbepicked')->count();
                $one = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
                $two = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
                $three = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
                $four = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
                $five = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
                $six = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
                $seven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
                $eight = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
                $nine = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
                $ten = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
                $eleven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
                $twelve = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();
                
                $seats2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('status','canbepicked')->count();
                $one2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','3')->first();
                $two2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','4')->first();
                $three2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','5')->first();
                $four2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','7')->first();
                $five2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','8')->first();
                $six2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','9')->first();
                $seven2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','10')->first();
                $eight2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','11')->first();
                $nine2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','12')->first();
                $ten2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','13')->first();
                $eleven2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','14')->first();
                $twelve2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','16')->first();

                return view('site.pages.book.index',compact('trip','one','two','three','four','five','six','seven','eight','nine','ten','eleven','twelve'
                ,'one2','two2','three2','four2','five2','six2','seven2','eight2','nine2','ten2','eleven2','twelve2','seats','seats2','stations1','stations2'));
            }
        }else{
            return redirect('/');
        }
    }

    public function order(SiteOrderRequest $request){
        $trip = Trip::find($request['trip_id']);
        $seats = '';
        $count = 0;
        $code = Code::where('name',$request['promocode'])->first();
        if($request['new_price'] != null){
            if($code != null){
                Code::where('name',$request['promocode'])->update(['usage'=> $code->usage-1]);
                $order = Order::create([
                    'status' => 'pending',
                    'total' => $request['new_price'],
                    'special_addon' => $request['special_addon'],
                    'station1_id' => $request['pick_up'],
                    'station2_id' => $request['drop_off'],
                    'trip_id' => $request['trip_id'],
                    'user_id' => $request['user_id'],
                    'address' => $request['address'],
                    'code_id' => $code->id,
                ]);
                $persons = $trip->persons;
                if($request['canbepicked_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                Trip::where('id',$trip->id)->update(['persons'=>$persons]);
                $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
                    'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
                ]);
                $r = json_decode($authrequest->getBody());
                $session_token = $r->token;
                $orderreg = Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders', [
                  'auth_token' => $session_token,
                  'delivery_needed' => 'false',
                  'amount_cents' =>  $request['new_price']*100,
                  'currency' => 'EGP',
                  'items' => [],
                ]);
                $r2 = json_decode($orderreg->getBody());
                $cardpaymentkey = Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
                    'auth_token' => $session_token,
                    'amount_cents' => $request['new_price']*100,
                    'expiration' => '10800000',
                    'order_id' => $r2->id,
                    'billing_data' => [
                    'apartment' => Auth::user()->id,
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
                    'integration_id' => '106830',
                    'lock_order_when_paid' => 'True',
                ]);
                $r3 = json_decode($cardpaymentkey->getBody());
                $session_key = $r3->token;
                Order::where('id',$order->id)->update(['session_id'=>$session_key,'seats' => $seats]);
                return json_encode($this->respondSuccess(trans('messages.'.$this->messageKeyName().'.order',[
                    'model' => class_basename(get_class(new Order))
                ]),$order->id));
            }else{
                $order = Order::create([
                    'status' => 'pending',
                    'total' => $request['new_price'],
                    'special_addon' => $request['special_addon'],
                    'station1_id' => $request['pick_up'],
                    'station2_id' => $request['drop_off'],
                    'trip_id' => $request['trip_id'],
                    'user_id' => $request['user_id'],
                    'address' => $request['address'],
                ]);
                $persons = $trip->persons;
                if($request['canbepicked_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                Trip::where('id',$trip->id)->update(['persons'=>$persons]);
                $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
                    'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
                ]);
                $r = json_decode($authrequest->getBody());
                $session_token = $r->token;
                $orderreg = Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders', [
                  'auth_token' => $session_token,
                  'delivery_needed' => 'false',
                  'amount_cents' =>  $request['new_price']*100,
                  'currency' => 'EGP',
                  'items' => [],
                ]);
                $r2 = json_decode($orderreg->getBody());
                $cardpaymentkey = Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
                    'auth_token' => $session_token,
                    'amount_cents' => $request['new_price']*100,
                    'expiration' => '10800000',
                    'order_id' => $r2->id,
                    'billing_data' => [
                    'apartment' => Auth::user()->id,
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
                    'integration_id' => '106830',
                    'lock_order_when_paid' => 'True',
                ]);
                $r3 = json_decode($cardpaymentkey->getBody());
                $session_key = $r3->token;
                Order::where('id',$order->id)->update(['session_id'=>$session_key,'seats' => $seats]);
                return json_encode($this->respondSuccess(trans('messages.'.$this->messageKeyName().'.order',[
                    'model' => class_basename(get_class(new Order))
                ]),$order->id));
            }
        }else{
            $order = Order::create([
                'status' => 'pending',
                'special_addon' => $request['special_addon'],
                'total' => $trip->price,
                'station1_id' => $request['pick_up'],
                'station2_id' => $request['drop_off'],
                'trip_id' => $request['trip_id'],
                'user_id' => $request['user_id'],
                'address' => $request['address'],
            ]);
            $persons = $trip->persons;
                if($request['canbepicked_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_1'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S1   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','3')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_2'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S2   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','4')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_3'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S3   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','5')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_4'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S5   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','7')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_5'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S6   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','8')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_6'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S7   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','9')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_7'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S8   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','10')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_8'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S9   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','11')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_9'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S10   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','12')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_10'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S11   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','13')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_11'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S12   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','14')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                if($request['canbepicked2_12'] == 1){
                    TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->update(
                        ['status'=>'picked']
                    );
                    $count = $count + 1;
                    $seats .= 'S14   ';
                    $persons--;
                    $seat = TripSeat::where('trip_id',$trip->id)->where('bus_id',$trip->bus2_id)->where('name','16')->first();
                    OrderSeat::create([
                        'order_id' => $order->id,
                        'seat_id' => $seat->id,
                    ]);
                }
                Trip::where('id',$trip->id)->update(['persons'=>$persons]);
                $authrequest = Http::post('https://accept.paymobsolutions.com/api/auth/tokens', [
                    'api_key' => 'ZXlKaGJHY2lPaUpJVXpVeE1pSXNJblI1Y0NJNklrcFhWQ0o5LmV5SmpiR0Z6Y3lJNklrMWxjbU5vWVc1MElpd2ljSEp2Wm1sc1pWOXdheUk2TWpVeU56VXNJbTVoYldVaU9pSnBibWwwYVdGc0luMC4zLVJRSG1YWmY4R2JtT0ZGZFFna1VlcFRkQWFROFFVSWc0eVVGcS1yQURUNzkxNGlGSnZLcENnbTRoNlF1OEFvbEJjWDd3bFZKdmJLLW5BM1FFdGx2dw==',
                ]);
                $r = json_decode($authrequest->getBody());
                $session_token = $r->token;
                $orderreg = Http::post('https://accept.paymobsolutions.com/api/ecommerce/orders', [
                  'auth_token' => $session_token,
                  'delivery_needed' => 'false',
                  'amount_cents' =>  $trip->price*100,
                  'currency' => 'EGP',
                  'items' => [],
                ]);
                $r2 = json_decode($orderreg->getBody());
                $cardpaymentkey = Http::post('https://accept.paymobsolutions.com/api/acceptance/payment_keys', [
                    'auth_token' => $session_token,
                    'amount_cents' => $trip->price*100,
                    'expiration' => '10800000',
                    'order_id' => $r2->id,
                    'billing_data' => [
                    'apartment' => Auth::user()->id,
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
                    'integration_id' => '106830',
                    'lock_order_when_paid' => 'True',
                ]);
                $r3 = json_decode($cardpaymentkey->getBody());
                $session_key = $r3->token;
                Order::where('id',$order->id)->update(['session_id'=>$session_key,'seats' => $seats]);
            return json_encode($this->respondSuccess(trans('messages.'.$this->messageKeyName().'.order',[
                'model' => class_basename(get_class(new Order))
            ]),$order->id));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new Order))
        ])));
    }

    public function updateUser(UpdateUserRequest $request){
        $id = $request->id;
        $user = UserHelper::updateUser($request,$id);
        if($user)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.updateUser',[
            'model' => class_basename(get_class(new User))
        ])));
    }
    
    public function orderComplete(Request $request, $id){
        $order = Order::where('id',$id)->update(['status'=>'confirmed']);
        if($order)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.updateOrder',[
            'model' => class_basename(get_class(new Order))
        ])));
        else
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new Order))
        ])));
    }
    
    public function confirm(Request $request, $id){
        $order = Order::where('id',$id)->update(['status'=>'confirmed']);
        if($order)
        return redirect()->route('welcome');
    }
    
    public function orderCancel($id){
        $seats = OrderSeat::where('order_id',$id)->get();
        $persons = 0;
        $order = Order::find($id);
        $old = $order->persons;
        foreach($seats as $seat){
            TripSeat::where('id',$seat->seat_id)->update(['status'=>'canbepicked']);
            $persons++;
        }
        $new = $persons + $old;
        Order::where('id',$id)->update(['status'=>'canceled']);
        Trip::where('id',$order->trip_id)->update(['persons'=> $new]);
        return redirect()->back();
    }
    
    public function ticket($id)
    {
        $order = Order::find($id);
        return view('site.pages.success.ticket',compact('order'));
    }
    
    public function shipping($id)
    {
        $now = Carbon::now();
        $order = Order::find($id);
        return view('site.pages.success.shipping',compact('order','now'));
    }
}
