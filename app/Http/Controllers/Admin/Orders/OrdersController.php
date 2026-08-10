<?php

namespace App\Http\Controllers\Admin\Orders;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Order\StoreOrderRequest;
use App\Http\Requests\Order\UpdateOrderRequest;
use App\Helpers\OrderHelper;
use App\User;
use App\Order;
use App\OrderSeat;
use App\Code;
use App\Trip;
use App\TripSeat;
use App\Station;
use Illuminate\Http\Request;
use Auth;

class OrdersController extends MainController
{
    public $model = Order::class;

    public function insert(StoreOrderRequest $request){
        $order = OrderHelper::addOrder($request);
        if($order)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateOrderRequest $request){
        $id = $request->id;
        $order = OrderHelper::editOrder($request,$id);
        if($order)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::all();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function confirmed(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('status','confirmed')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function canceled(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('status','canceled')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function pending(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('status','pending')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function visaOnline(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('payment','Visa Online')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function cashOnline(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('payment','Kiosk Online')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function visaOffline(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('payment','Visa Offline')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }
    
    public static function cashOffline(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('payment','Cash Offline')->get();
        return view('admin.pages.orders.index.index', compact('orders'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $trip = Trip::find($id);
        $stations = Station::all();
        $codes = Code::where('status',1)->get();
        $trips = Trip::where('status',1)->get();
        $users = User::where('role','!=','admin')->get();
        $one = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','1')->first();
            $two = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','2')->first();
            $three = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','3')->first();
            $four = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','4')->first();
            $five = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','5')->first();
            $six = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','6')->first();
            $seven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','7')->first();
            $eight = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','8')->first();
            $nine = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','9')->first();
            $ten = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','10')->first();
            $eleven = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','11')->first();
            $twelve = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','12')->first();
            $thirteen = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','13')->first();
            $fourteen = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','14')->first();
            $fifteen = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','15')->first();
            $sixteen = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus1_id)->where('name','16')->first();
    
            $one2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','1')->first();
            $two2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','2')->first();
            $three2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','3')->first();
            $four2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','4')->first();
            $five2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','5')->first();
            $six2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','6')->first();
            $seven2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','7')->first();
            $eight2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','8')->first();
            $nine2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','9')->first();
            $ten2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','10')->first();
            $eleven2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','11')->first();
            $twelve2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','12')->first();
            $thirteen2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','13')->first();
            $fourteen2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','14')->first();
            $fifteen2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','15')->first();
            $sixteen2 = TripSeat::where('trip_id',$id)->where('bus_id',$trip->bus2_id)->where('name','16')->first();
        return view('admin.pages.orders.add.index',compact('codes','stations','users','trips','trip','one','two','three','four','five','six','seven','eight','nine','ten','eleven','twelve','thirteen','fourteen','fifteen','sixteen'
            ,'one2','two2','three2','four2','five2','six2','seven2','eight2','nine2','ten2','eleven2','twelve2','thirteen2','fourteen2','fifteen2','sixteen2'));
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $order = Order::find($id);
        if($order)
        return view('admin.pages.orders.edit.index', compact('order'));
        else
        return redirect('/admin/orders');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        Order::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.canceled',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
    
    public function confirm(Request $request,$id){
        Order::where('id',$id)->update(['status'=>'confirmed']);
        return redirect()->back();
    }
    
    
    public function cancel(Request $request,$id){
        Order::where('id',$id)->update(['status'=>'canceled']);
        return redirect()->back();
    }
}