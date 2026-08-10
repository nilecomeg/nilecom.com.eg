<?php

namespace App\Http\Controllers\Admin\Users;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\User\StoreUserRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Helpers\UserHelper;
use App\User;
use App\Country;
use App\Payment;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class UsersController extends MainController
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
    
    public function send(Request $request){
        $id = $request->parent_id;
        $user = UserHelper::sendMessage($request,$id);
        if($user)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $users = User::all();
        $locale = env('LOCALE');
        return view('admin.pages.users.index.index', compact('users'));
        }
    }

    public static function add(){
        $roles = Role::all();
        $countries = Country::all();
        return view('admin.pages.users.add.index', compact('roles','countries'));
    }
    
    public static function message($id){
        $parent = User::find($id);
        $children = Children::where('parent_id', $id)->get();
        return view('admin.pages.users.message.index', compact('parent','children'));
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $user = User::find($id);
        $countries = Country::all();
        $roles = Role::all();
        if($user)
        return view('admin.pages.users.edit.index', compact('user','roles','countries'));
        else
        return redirect('/admin/users');
        }
    }
    
    public static function payment($id){
        $student = User::find($id);
        if($student)
        return view('admin.pages.users.payment.index', compact('student'));
        else
        return redirect('/admin/users');
    }
    
    public function addPayment(Request $request){
        $payments = $request->payments;
        $student = User::find($request['student_id']);
        foreach($payments as $payment){
            Payment::create([
                'date' => $payment['date'],
                'name' => $payment['name'],
                'egp_amount' => $payment['egp_amount'],
                'usd_amount' => $payment['usd_amount'],
                'euro_amount' => $payment['euro_amount'],
                'student_id' => $request['student_id'],
                'paid' => 0
            ]);
        }
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new Payment))
        ])));
    }
    
    public static function plan($id){
        $pay = Payment::find($id);
        return view('admin.pages.users.payment.edit', compact('pay'));
    }

    public function editPlan(Request $request){
        $pay_id = $request->pay_id;
        $pay = Payment::find($pay_id);
        $student = User::find($pay['student_id']);
        Payment::create([
            'date' => $request['date'],
            'egp_amount' => $request['egp_amount'],
            'usd_amount' => $request['usd_amount'],
            'euro_amount' => $request['euro_amount'],
            'name' => $pay['name'],
            'student_id' => $pay['student_id'],
            'paid' => 0
        ]);
        Payment::where('id',$pay_id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new Payment))
        ])));
    }
    
    public function paymentDestroy(Request $request){
        $id = $request->input('id');
        if (!$payment = Payment::find($id)) {
            $student = User::find($payment['student_id']);
                    Log::create([
                        'user_id' => Auth::user()->id,
                        'notes' => "Student Payment Deleted : $student->name $student->middle_name"
                    ]);
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new Payment))]));
        }
        Payment::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new Payment))
        ])));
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

    public function insertData(Request $request){
        $lead = UserHelper::insertData($request);
        if($lead)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function upload(){
        return view('admin.pages.users.index.upload');
    }
}