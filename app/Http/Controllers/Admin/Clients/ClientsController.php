<?php

namespace App\Http\Controllers\Admin\Clients;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Helpers\UserHelper;
use App\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class ClientsController extends MainController
{
    public $model = User::class;

    public function insert(StoreUserRequest $request){
        $user = UserHelper::addUser($request);
        if($user)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateUserRequest $request){
        $id = $request->id;
        $user = UserHelper::editUser($request,$id);
        if($user)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $clients = User::where('role','guest')->get();
        $locale = env('LOCALE');
        return view('admin.pages.clients.index.index', compact('clients'));
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $roles = Role::where('name','!=','editor')->where('name','!=','guest')->get();
            return view('admin.pages.clients.add.index', compact('roles'));
        }
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $user = User::find($id);
        $roles = Role::where('name','!=','editor')->where('name','!=','guest')->get();
        if($user)
        return view('admin.pages.clients.edit.index', compact('user','roles'));
        else
        return redirect('/admin/clients');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$user = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        User::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}