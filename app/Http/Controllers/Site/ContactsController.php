<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\MainController;
use App\Http\Requests\Contact\StoreSubscriberRequest;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Requests\Contact\StoreMessageRequest;
use App\Http\Requests\Review\StoreReviewRequest;
use App\Http\Requests\Contact\StoreApplyRequest;
use App\Http\Requests\User\StoreUserRequest;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\VerifyEmail;
use App\ProductReview;
use App\Contact;
use App\Subscriber;
use App\EventContact;
use App\FactoryContact;
use App\Apply;
use App\Event;
use App\Blog;
use App\About;
use App\User;
use App\Category;
use App\Categ;
use App\Message;
use Illuminate\Http\Request;
use Auth;
use Hash;
use Carbon;

class ContactsController extends MainController
{
    public $model = Contact::class;

    public function contact()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        $articles = Blog::where('status', 1)->where('type', 'Press Release')->get();
        return view('site.pages.contact.index',compact('about','categories','now','articles','services','solutions'));
    }

    public function insert(StoreContactRequest $request){
        $contact = Contact::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'message' => $request['message'],
            'country' => $request['country'],
            'company' => $request['company'],
            'inquiry' => $request['inquiry'],
            'product_id' => $request['product_id'],
        ]);
        if($contact){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.contact',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function eventContact(Request $request){
        $contact = EventContact::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'venue' => $request['venue'],
            'date_from' => $request['date_from'],
            'date_to' => $request['date_to'],
            'contact_name' => $request['contact_name'],
            'url' => $request['url'],
        ]);
        if($contact){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.contact',[
                'model' => class_basename(get_class(new Event))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new Event))
        ])));
    }
    
    public function factoryContact(Request $request){
        $contact = FactoryContact::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'job_function' => $request['job_function'],
            'country' => $request['country'],
            'company' => $request['company'],
            'job_title' => $request['job_title'],
            'city' => $request['city'],
            'product' => $request['product'],
            'type' => $request['type'],
            'factory_id' => $request['factory_id'],
        ]);
        if($contact){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.contact',[
                'model' => class_basename(get_class(new FactoryContact))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new FactoryContact))
        ])));
    }
    
    public function newUser(StoreUserRequest $request){
            $code = mt_rand(100000,1000000);
            $user = User::create([
                'name' => $request['name'],
                'role' => 'guest',
                'email' => $request['email'],
                'password' => Hash::make($request['password']),
                'address' => $request['address'],
                'city' => $request['city'],
                'state' => $request['state'],
                'country' => $request['country'],
                'website' => $request['website'],
                'mobile' => $request['mobile'],
                'phone' => $request['phone'],
                'fax' => $request['fax'],
                'company' => $request['company'],
                'bio' => $request['bio'],
                'business' => $request['business'],
                'products' => $request['products'],
                'verify' => $code,
            ]);
            $mail = Mail::to($request['email'])->send(new VerifyEmail($code));
            if($user){
                return redirect()->route('verify', ['id' => $user->id]);
            }
        
    }
    
    public function verify($id)
    {
        $user = User::find($id);
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.login.verify',compact('about','categories','now','user'));
    }
    
    public function resendverify(Request $request,$id,$email){
        $user = User::find($id);
        $code = mt_rand(100000,1000000);
        User::where('id',$id)->update([
            'verify' => $code,
        ]);
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        Mail::to($email)->send(new VerifyEmail($code),['code' => $code]);
        return view('site.pages.login.verify',compact('about','categories','now','user'));
    }
    
    public function emailverify(Request $request){
        $user = User::find($request->user_id);
        if($user->verify == $request['otp']){
            User::where('id',$request->user_id)->update([
                'status' => 1,
            ]);
            return redirect()->route('signin');
        }else{
            return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.verificationFailed',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }
    
     public function applyNow()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.contact.apply',compact('about','categories'));
    }
    
    public function applyNows(StoreApplyNowRequest $request){
        $apply = ApplyNow::create([
            'first_name' => $request['first_name'],
            'last_name' => $request['last_name'],
            'email' => $request['email'],
            'mobile' => $request['mobile'],
            'gender' => $request['gender'],
            'age' => $request['age'],
            'program' => $request['program'],
            'study' => $request['study'],
            'cv' => $request['cv'],
            'country' => $request['country'],
        ]);
        if($apply){
            $file = $request->file('cv');
            $path = public_path('files');
            if($file != null){
                $image = Uploader::upload($file,$path);
                ApplyNow::where('id',$apply->id)->update([
                    'cv' => $image,
                ]);
            }
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.apply',[
                'model' => class_basename(get_class(new Apply))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }
    
    public function apply(StoreApplyRequest $request){
        $apply = Apply::create([
            'name' => $request['name'],
            'email' => $request['email'],
            'mobile' => $request['mobile'],
            'program' => $request['program'],
            'company' => $request['company'],
        ]);
        if($apply){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.apply',[
                'model' => class_basename(get_class(new Apply))
            ])));
        }else{
            return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }
    
    public function sendMessage(StoreMessageRequest $request){
        $message = Message::create([
            'subject' => $request['subject'],
            'about' => $request['about'],
            'from' => Auth::user()->id,
            'user_id' => Auth::user()->id,
            'message' => $request['message'],
            'type' => 'outbox',
        ]);
        if($message){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.contact',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function review(StoreReviewRequest $request){
        $review = ProductReview::create([
            'product_id' => $request['product_id'],
            'name' => $request['name'],
            'email' => $request['email'],
            'phone' => $request['phone'],
            'review' => $request['review'],
        ]);
        if($review){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.contact',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function subscriber(StoreSubscriberRequest $request){
        $mail = Mail::to($request['email'])->send(new WelcomeEmail());
        $subscriber = Subscriber::create([
            'email' => $request['email']
        ]);
        if($mail){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.subscriber',[
                'model' => class_basename(get_class(new Subscriber))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new Subscriber))
        ])));
    }
    
    public function unsubscribe(){
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        $articles = Blog::where('status', 1)->where('type', 'Press Release')->get();
        return view('site.pages.contact.index',compact('about','categories','now','articles'));
    }
}
