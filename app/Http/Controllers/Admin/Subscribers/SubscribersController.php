<?php

namespace App\Http\Controllers\Admin\Subscribers;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Subscriber\StoreSubscriberRequest;
use App\Http\Requests\Subscriber\UpdateSubscriberRequest;
use App\Helpers\SubscriberHelper;
use App\Subscriber;
use App\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\VerifyEmail;
use Auth;

class SubscribersController extends MainController
{
    public $model = Subscriber::class;

    public function insert(StoreSubscriberRequest $request){
        $subscriber = SubscriberHelper::addSubscriber($request);
        if($subscriber)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function send(StoreSubscriberRequest $request){
        $id = $request->id;
        $code = "Newsletter";
        $mail = Mail::to($request['email'])->send(new VerifyEmail($code));
        if($mail)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.mailSend',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function sendMessages(Request $request){
        $id = $request->id;
        $subject = $request->subject;
        $users = Subscriber::get();
        
        foreach($users as $user){
            $mail = Mail::to($user->email)->send(new WelcomeEmail());
        }
        
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.mailSend',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateSubscriberRequest $request){
        $id = $request->id;
        $subscriber = SubscriberHelper::editSubscriber($request,$id);
        if($subscriber)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $subscribers = Subscriber::all();
        return view('admin.pages.subscribers.index', compact('subscribers'));
        }
    }

    public static function messageAll(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            return view('admin.pages.subscribers.send');
        }
    }
    
    public static function message($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $subscribers = Subscriber::get();
            return view('admin.pages.subscribers.add.index', compact('subscribers'));
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $subscriber = Subscriber::find($id);
        if($subscriber)
        return view('admin.pages.subscribers.edit.index', compact('message'));
        else
        return redirect('/admin/subscribers');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$subscriber = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Subscriber::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('subscribers.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}