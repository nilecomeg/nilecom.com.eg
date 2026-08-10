<?php

namespace App\Http\Controllers\Admin\Events;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Event\StoreEventRequest;
use App\Http\Requests\Event\UpdateEventRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\EventHelper;
use App\Country;
use App\Event;
use App\Categ;
use Illuminate\Http\Request;
use Auth;

class EventsController extends MainController
{
    public $model = Event::class;

    public function insert(StoreEventRequest $request){
        $event = EventHelper::addEvent($request);
        if($event)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateEventRequest $request){
        $id = $request->id;
        $event = EventHelper::editEvent($request,$id);
        if($event)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $events = Event::orderBy('date','desc')->get();
        
        if(Auth::user()->role == 'admin')
        return view('admin.pages.events.index.index', compact('events'));
        else
        return redirect()->back();
    }

    public static function add(){
        $groups = Categ::all();
        $countries = Country::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.events.add.index', compact('groups','countries'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $event = Event::find($id);
            $countries = Country::all();
            if($event){
                $groups = Categ::all();
                return view('admin.pages.events.edit.index', compact('event','groups','countries'));
            }else{
                return redirect('/admin/events');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$event = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Event::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($event = ($this->model)::find($id)) {
            $event->status = 1;
            $event->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($event = ($this->model)::find($id)) {
            $event->status = 0;
            $event->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $events = Event::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.events.index.index', compact('events'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $events = Event::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.events.index.index', compact('events'));
        else
        return redirect()->back();
    }
}