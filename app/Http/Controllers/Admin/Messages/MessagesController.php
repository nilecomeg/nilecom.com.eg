<?php

namespace App\Http\Controllers\Admin\Messages;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Http\Requests\Message\UpdateMessageRequest;
use App\Helpers\MessageHelper;
use App\Message;
use App\City;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class MessagesController extends MainController
{
    public $model = Message::class;

    public function insert(StoreMessageRequest $request){
        $message = MessageHelper::addMessage($request);
        if($message)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function send(StoreMessageRequest $request){
        $id = $request->id;
        $message = MessageHelper::addMessage($request,$id);
        if($message)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateMessageRequest $request){
        $id = $request->id;
        $message = MessageHelper::editMessage($request,$id);
        if($message)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $messages = Message::all();
        return view('admin.pages.messages.index.index', compact('messages'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $parents = User::where('role','parent')->get();
            return view('admin.pages.messages.add.index', compact('parents'));
        }
    }
    
    public static function message($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $parent = User::find($id);
            $students = Children::where('parent_id',$id)->get();
            return view('admin.pages.messages.add.index', compact('parent','students'));
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $message = Message::find($id);
        if($message)
        return view('admin.pages.messages.edit.index', compact('message'));
        else
        return redirect('/admin/messages');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$message = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Message::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}