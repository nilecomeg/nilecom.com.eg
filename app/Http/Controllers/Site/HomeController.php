<?php

namespace App\Http\Controllers\Site;

use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Support\Facades\Http;
use App\Http\Requests\Order\SiteOrderRequest;
use Illuminate\Http\Request;
use GuzzleHttp\Psr7\Request as GuzzleRequest;
use App\Http\Requests\User\UpdateUserRequest;
use App\Helpers\UserHelper;
use App\OrderProduct;
use App\Category;
use App\About;
use App\User;
use App\Order;
use App\Event;
use App\Advertising;
use App\Document;
use App\Product;
use App\ProductGallery;
use App\ProductReview;
use App\Blog;
use App\Slider;
use App\Size;
use App\Type;
use App\Visit;
use App\Country;
use App\Cat;
use App\Research;
use App\Message;
use App\Gallery;
use App\News;
use App\Factory;
use Carbon;
use Auth;

class HomeController extends Controller
{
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
        $now = Carbon::now();
        $weekMap = [
            0 => 'Saturday',
            1 => 'Sunday',
            2 => 'Monday',
            3 => 'Tuesday',
            4 => 'Wednesday',
            5 => 'Thursday',
            6 => 'Friday',
        ];
        $dayOfTheWeek = Carbon::now()->dayOfWeek;
        $weekday = $weekMap[$dayOfTheWeek];
        $categories = Category::all();
        $products = Product::where('status',1)->orderBy('_order','asc')->paginate(6);
        $check = Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->first();
        if($check != null){
            Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->update(['number'=> $check->number + 1]);
        }elseif($check == null){
            Visit::create(['date'=> Carbon::parse($now)->format('d-m-Y') , 'number' => 1]);
        }
        $about = About::find(1);
        $sliders = Slider::where('status',1)->get();
        $category1 = Category::find(2);
        $category2 = Category::find(20);
        $category3 = Category::find(23);
        $category4 = Category::find(24);
        $category5 = Category::find(27);
        $category6 = Category::find(29);
        $articles = Blog::where('status',1)->paginate(6);
        return view('site.pages.home.index',compact('products','now','weekday','category1','category2','category3','category4','category5','category6','about','sliders','categories','articles'));
    }

    public function home()
    {
        $count = Cart::count();
        return view('welcome',compact('count'));
    }

    public function dashboard()
    {
        return view('admin.pages.home.home');
    }

    public function checkout($id)
    {
        $about = About::find(1);
        $categories = Category::all();
        $order = Order::find($id);
        if($order)
        return view('site.pages.pay.pay',compact('order','categories','about'));
        else
        return redirect('/');
    }

    public function blogdetails()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->paginate(12);
        $categories = Category::all();
        return view('site.pages.article.index',compact('articles','about','categories','now'));
    }

    public function article($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Blog::find($id);
        $articles = Blog::where('status',1)->paginate(8);
        $trending = Blog::where('status',1)->orderBy('hits','desc')->paginate(12);
        $categories = Type::all();
        $hits = 0;
        if($article->hits == null){
            $hits = 0;
        }else{
           $hits =  $article->hits;
        }
        Blog::where('id',$id)->update(["hits" => $hits + 1]);
        return view('site.pages.article.index',compact('article','about','categories','articles','now','trending'));
    }
    
    public function event($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Event::find($id);
        $articles = Event::where('status',1)->paginate(8);
        $categories = Cat::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','Events')->get();
        return view('site.pages.events.details',compact('articles','article','about','categories','sliders','now','ads'));
    }

    public function jobdetails()
    {
        $now = Carbon::now();
        $categories = Category::all();
        $products = Product::where('status',1)->orderBy('_order','asc')->paginate(6);
        $check = Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->first();
        if($check != null){
            Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->update(['number'=> $check->number + 1]);
        }elseif($check == null){
            Visit::create(['date'=> Carbon::parse($now)->format('d-m-Y') , 'number' => 1]);
        }
        $about = About::find(1);
        $sliders = Slider::where('status',1)->get();
        $category1 = Category::find(1);
        $category2 = Category::find(2);
        $category3 = Category::find(20);
        $category4 = Category::find(21);
        $category5 = Category::find(23);
        $category6 = Category::find(24);
        $articles = Blog::where('status',1)->paginate(6);
        return view('site.pages.jobs.details',compact('now','products','category1','category2','category3','category4','category5','category6','about','sliders','categories','articles'));
    }

    public function newsdetails($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Blog::find($id);
        $articles = Blog::where('status',1)->orderBy('date','desc')->where('type','News')->paginate(12);
        $hits = 0;
        if($article->hits == null){
            $hits = 0;
        }else{
           $hits =  $article->hits;
        }
        Blog::where('id',$id)->update(["hits" => $hits + 1]);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $trending = Blog::where('status',1)->orderBy('hits','desc')->paginate(12);
        return view('site.pages.article.index',compact('articles','article','about','categories','sliders','now','trending'));
    }
    
    public function factorydetails($id)
    {
        $factory_id = $id;
        $now = Carbon::now();
        $about = About::find(1);
        $article = Factory::find($id);
        $articles = Factory::where('status',1)->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','Directory')->get();
        return view('site.pages.directory.details',compact('ads','articles','article','about','categories','sliders','now','factory_id'));
    }
    
    public function factorylist($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $category = Category::find($id);
        $factories = $category->factories()->get();
        $categories = Category::all();
        $countries = Country::all();
        $ads = Advertising::where('status',1)->where('page','Directory')->get();
        return view('site.pages.directory.list',compact('ads','factories','about','categories','now','countries'));
    }
    
    public function factorysearch(Request $request)
    {
        $city = $request->city;
        $now = Carbon::now();
        $about = About::find(1);
        $category = Category::find($request->category);
        $factories = Factory::where('name',$request->factory)->get();
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.directory.search',compact('factories','about','categories','now','countries','city'));
    }
    
    public function factorylist1($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $factories = Factory::where('sub1_id',$id)->get();
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.directory.list',compact('factories','about','categories','now','countries'));
    }
    
    public function factorylist2($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $factories = Factory::where('sub2_id',$id)->get();
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.directory.list',compact('factories','about','categories','now','countries'));
    }
    
    public function factorylist3($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $factories = Factory::where('sub3_id',$id)->get();
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.directory.list',compact('factories','about','categories','now','countries'));
    }
    
    public function factorylist4($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $factories = Factory::where('sub4_id',$id)->get();
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.directory.list',compact('factories','about','categories','now','countries'));
    }
    
    public function research($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Research::find($id);
        $articles = Research::where('status',1)->paginate(8);
        $categories = Cat::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.researches.details',compact('articles','article','about','categories','sliders','now'));
    }
    
    public function student($id)
    {
        $about = About::find(1);
        $categories = Category::all();
        $child = Children::find($id);
        $documents = Document::where('child_id',$id)->get();
        if($child)
        return view('site.pages.student.index',compact('child','categories','about','documents'));
        else
        return redirect('/');
    }

    public function profile()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.profile.index',compact('about','categories','now','countries'));
    }

    public function lang(Request $request,$locale) {        
        $request->session()->put('locale',$locale);
        return back();
    }

    public function code(Request $request)
    {
        $name = $request->input('code');
        $code = Code::where('name',$name)->where('status',1)->first();
        echo json_encode($code);
    }
    
    public function success($id)
    {
        Order::where('id',$id)->update(['status'=>'confirmed']);
        Cart::destroy();
        $about = About::find(1);
        $categories = Category::all();
        $order = Order::find($id);
        return view('site.pages.success.index',compact('order','categories','about'));
    }

    public function order(Request $request){
        $order = Order::create([
            'status' => 'pending',
            'total' => (integer)$request['total'],
            'subtotal' => (integer)$request['subtotal'],
            'name' => $request['name'],
            'mobile' => $request['phone'],
            'email' => $request['email'],
            'product_id' => $request['product_id'],
            'notes' => $request['message'],
        ]);
        $code = "SafirtElArab-$order->id";
        Order::where('id',$order->id)->update(['code' => $code]);
        return json_encode($this->respondSuccess(trans('messages.'.$this->messageKeyName().'.order',[
            'model' => class_basename(get_class(new Order))
        ]),$order->id));
    }

    public function updateUser(UpdateUserRequest $request){
        $id = $request->id;
        $user = UserHelper::updateUser($request,$id);
        if($user)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.updateUser',[
            'model' => class_basename(get_class(new User))
        ])));
    }
    
    public function orderComplete(Request $request, $id){
        $order = Order::where('id',$id)->update(['status'=>'confirmed']);
        Cart::destroy();
        if($order)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.updateOrder',[
            'model' => class_basename(get_class(new Order))
        ])));
        else
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new Order))
        ])));
    }
    
    public function confirm(Request $request, $id){
        $order = Order::where('id',$id)->update(['status'=>'confirmed']);
        if($order)
        return redirect()->route('welcome');
    }
    
    public function orderCancel($id){
        $order = Order::where('id',$id)->update(['status'=>'canceled']);
        $products = OrderProduct::where('order_id',$id)->get();
        foreach($products as $product){
            $p = Product::find($product->product_id);
            Product::where('id',$product->product_id)->update(['stock'=> $p->stock + 1]);
        }
        return redirect()->back();
    }
}
