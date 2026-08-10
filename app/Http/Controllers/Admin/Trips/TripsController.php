<?php

namespace App\Http\Controllers\Admin\Trips;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Trip\StoreTripRequest;
use App\Http\Requests\Trip\UpdateTripRequest;
use App\Helpers\TripHelper;
use App\TripSeat;
use App\Station;
use App\Trip;
use App\Bus;
use App\City;
use App\Order;
use App\User;
use Illuminate\Http\Request;
use Auth;
use DB;

class TripsController extends MainController
{
    public $model = Trip::class;

    public function insert(StoreTripRequest $request){
        $trip = TripHelper::addTrip($request);
        if($trip)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    function from(Request $request){
        $id = $request->input('id');
        $stations = DB::table('stations')
            ->join('stations_translation','stations.id','stations_translation.station_id')
            ->select('stations.id as station_id','stations_translation.name as station_name')
            ->where('stations.city_id', '=', $id)
            ->where('stations_translation.locale', '=', 'ar')
            ->where('stations.deleted_at', '=', null)
            ->get();
        echo json_encode($stations);
    }

    function to(Request $request){
        $id = $request->input('id');
        $stations = DB::table('stations')
            ->join('stations_translation','stations.id','stations_translation.station_id')
            ->select('stations.id as station_id','stations_translation.name as station_name')
            ->where('stations.city_id', '=', $id)
            ->where('stations_translation.locale', '=', 'ar')
            ->where('stations.deleted_at', '=', null)
            ->get();
        echo json_encode($stations);
    }

    public function update(UpdateTripRequest $request){
        $id = $request->id;
        $trip = TripHelper::editTrip($request,$id);
        if($trip)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $trips = Trip::all();
        return view('admin.pages.trips.index.index', compact('trips'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $cities = City::all();
        $buses = Bus::where('status',1)->get();
        $drivers = User::where('role','=','driver')->get();
        return view('admin.pages.trips.add.index',compact('cities','buses','drivers'));
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $trip = Trip::find($id);
        if($trip){
            $cities = City::all();
            $drivers = User::where('role','=','driver')->get();
            $buses = Bus::where('status',1)->get();
            $stations_from = Station::where('city_id',$trip->city1_id)->get();
            $stations_to = Station::where('city_id',$trip->city2_id)->get();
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
            
            return view('admin.pages.trips.edit.index', compact('trip','cities','buses','one','two','three','four','five','six','seven','eight','nine','ten','eleven','twelve','thirteen','fourteen','fifteen','sixteen'
            ,'one2','two2','three2','four2','five2','six2','seven2','eight2','nine2','ten2','eleven2','twelve2','thirteen2','fourteen2','fifteen2','sixteen2','drivers','stations_from','stations_to'));
        }else{
        return redirect('/admin/trips');
        }
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$trip = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Trip::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
    
    public function activateTrip($id){
        $trip = Trip::where('id',$id)->update(['status'=>'1']);
        return redirect()->back();
    }
    
    public function deactivateTrip($id){
        $trip = Trip::where('id',$id)->update(['status'=>'0']);
        return redirect()->back();
    }
    public static function orders($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $orders = Order::where('trip_id', $id)->where('status','confirmed')->get();
        return view('admin.pages.orders.index.trip', compact('orders'));
        }
    }
}