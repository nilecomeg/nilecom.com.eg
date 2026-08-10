<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\MainController;
use Illuminate\Http\Request;
use App\Subscriber;
use App\Contact;
use App\Visit;
use App\User;
use App\Course;
use App\Document;
use App\Message;
use App\Invoice;
use App\Payment;
use App\Order;
use App\FactoryContact;
use App\EventContact;
use Carbon;
use Auth;

class HomeController extends MainController
{
    public $model = Contact::class;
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
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else
        return view('home');
    }

    public function dashboard()
    {
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
            $now = Carbon::now();
            $visits = Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->first();
            $orders = Order::where('status','confirmed')->where('created_at',Carbon::parse($now))->sum('total');
            return view('admin.pages.home.home',compact('visits','orders'));
        }
    }
    
    public function student($id)
    {
        $student = User::find($id);
        $courses = Course::where('user_id',$id)->get();
        $invoices = Invoice::where('student_id',$id)->get();
        $payments = Payment::where('student_id',$id)->get();
        $documents = Document::where('user_id',$id)->get();
        $messages = Message::where('from', $id)->orderBy('created_at','desc')->get();
        return view('admin.pages.students.index',compact('courses','payments','documents','messages','student','invoices'));
    }

    public function contacts()
    {
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $contacts = Contact::all();
        return view('admin.pages.contacts.index.index', compact('contacts'));
        }
    }
    
    public function factoryContacts()
    {
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $contacts = FactoryContact::all();
        return view('admin.pages.contacts.index.factory', compact('contacts'));
        }
    }
    
    public function eventContacts()
    {
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $contacts = Contact::all();
        return view('admin.pages.contacts.index.event', compact('contacts'));
        }
    }

    public function destroyMessage(Request $request){
        $id = $request->input('id');
        if (!$speak = Contact::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Contact::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function factorydestroyMessage(Request $request){
        $id = $request->input('id');
        if (!$speak = FactoryContact::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new FactoryContact))]));
        }
        FactoryContact::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new FactoryContact))
        ])));
    }
    
    public function eventdestroyMessage(Request $request){
        $id = $request->input('id');
        if (!$speak = EventContact::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new EventContact))]));
        }
        EventContact::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new EventContact))
        ])));
    }

    public function subscribers()
    {
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $subscribers = Subscriber::all();
        return view('admin.pages.subscribers.index',compact('subscribers'));
        }
    }
    

    public function destroySubscriber(Request $request){
        $id = $request->input('id');
        if (!$subscriber = Subscriber::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Subscriber::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
}
