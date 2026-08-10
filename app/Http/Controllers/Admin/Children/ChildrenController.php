<?php

namespace App\Http\Controllers\Admin\Children;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Children\StoreChildrenRequest;
use App\Http\Requests\Children\UpdateChildrenRequest;
use App\Helpers\ChildrenHelper;
use App\User;
use App\Classes;
use App\DocumentType;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class ChildrenController extends MainController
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
            $users = User::where('role','student')->get();
            return view('admin.pages.users.index.index', compact('users'));
        }
    }

    public static function add(){
        $roles = Role::all();
        return view('admin.pages.users.add.index', compact('roles'));
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $user = User::find($id);
        $roles = Role::all();
        if($user)
        return view('admin.pages.users.edit.index', compact('user','roles'));
        else
        return redirect('/admin/users');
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
    
    public static function uploadDocs($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $documents = DocumentType::all();
            $student = User::find($id);
            return view('admin.pages.children.upload.index', compact('documents','student'));
        }
    }
    
    public function upload(Request $request){
        $id = $request->id;
        $student = ChildrenHelper::upload($request,$id);
        if($student)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
}