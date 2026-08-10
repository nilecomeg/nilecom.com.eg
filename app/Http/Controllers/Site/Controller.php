<?php

namespace App\Http\Controllers\Site;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Response as illuminateResponse;
use Illuminate\Database\Eloquent\Builder;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeEmail;
use App\Mail\VerifyEmail;
use App\User;
use App\Event;
use App\Research;
use App\Product;
use App\ProductGallery;
use App\ProductReview;
use App\Category;
use App\Categ;
use App\Country;
use App\Blog;
use App\Slider;
use App\About;
use App\Size;
use App\Type;
use App\Cat;
use App\Visit;
use App\Message;
use App\Factory;
use App\Advertising;
use App\Gallery;
use App\Children;
use App\Solution;
use App\Service;
use Carbon;
use Auth;

class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $statusCode = 200;

    public function getStatusCode()
    {
        return $this->statusCode;
    }

    /**
     * @param mixed $statusCode
     * @return $this
     */
    public function setStatusCode($statusCode)
    {
        $this->statusCode = $statusCode;
        return $this;
    }

    public function respondNotFound($message = 'Not Found!')
    {
        return $this->setStatusCode(illuminateResponse::HTTP_NOT_FOUND)->respondWithError($message);
    }

    public function respondValidationError($message = 'Validation Error Check Your Parameter')
    {
        return $this->setStatusCode(illuminateResponse::HTTP_UNPROCESSABLE_ENTITY)->respondWithError($message);
    }

    public function respondBadRequest($message = 'Something Went Wrong With Request')
    {
        return $this->setStatusCode(illuminateResponse::HTTP_BAD_REQUEST)->respondWithError($message);
    }

    public function respondUnAuthorized($message = 'Unauthorized')
    {
        return $this->setStatusCode(illuminateResponse::HTTP_UNAUTHORIZED)->respondWithError($message);
    }

    protected function respondAccessDenied($message = 'Access denied')
    {
        return $this->setStatusCode(illuminateResponse::HTTP_FORBIDDEN)->respondWithError($message);
    }

    protected function respondCreated($message)
    {
        return $this->setStatusCode(illuminateResponse::HTTP_CREATED)->respond([
            'message' => $message,
        ]);
    }

    public function respondWithError($message)
    {
        return $this->respond([
            'message' => $message,
            'status_code' =>422
        ]);
    }
    
    public function respondWithErrors($message)
    {
        return $this->respond([
            'message' => $message,
            'status_code' =>500
        ]);
    }

    public function respondWithErrorss($message)
    {
        return $this->respond([
            'message' => $message,
            'status_code' =>400
        ]);
    }

    public function respondWithSuccess($message)
    {
        return $this->respond([
            'message' =>$message,
            'status_code' =>$this->getStatusCode()
        ]);
    }

    /**
     * @param $data
     * @param array $headers
     * @return \Illuminate\Http\JsonResponse
     */
    public function respond($data, $headers = [])
    {
        return response()->json(['data' => $data], $this->getStatusCode(), $headers);
    }

    protected function respondWithPagination(LengthAwarePaginator $paginatedResult,$data)
    {
        $data = array_merge($data, [

            'paginator' => [
                'totalCount' => $paginatedResult->total(),
                'totalPages' => ceil($paginatedResult->total() / $paginatedResult->perPage()),
                'currentPage' => $paginatedResult->currentPage(),
                'limit' => $paginatedResult->perPage()
            ]
        ]);

        return $this->respond($data);
    }

    /**
     * this will be a hook after collection results
     * from resources
     * @param $results
     * @return mixed
     */
    public function indexQueryResult($results)
    {
        return $results;
    }

    /**
     * this method used for show , destroy , update to find the model
     * @param $id
     * @return mixed
     */
    public function findModel($id)
    {
        return ($this->model)::find($id);
    }
    
    /**
     * this will return the resource class
     * @return mixed
     */
    public function resourceClass()
    {
        return $this->resourceOrRequestClass('resource');
    }

    /**
     * this method if the property of resource or request
     * not exist it will try to dynamically get the resource or request class
     * from the model and in this case it will return
     * App/Http/Resources/User/UserResource for example
     * or App/Http/Requests/User/UserRequest
     * @return mixed
     */
    public function resourceOrRequestClass($property , $classPrefix = '')
    {
        if(isset($this->{$property}))
        {
            return $this->{$property};
        }

        $className = str_singular(class_basename(get_class(new $this->model)));

        $requestOrResource = str_contains($property,'resource') ? 'Resources' : 'Requests';

        return 'App'.'\\Http\\'.$requestOrResource.'\\'.$className.'\\'.ucfirst(str_singular($classPrefix)).$className.str_singular($requestOrResource);
    }

    /**
     * this will return the translation message key name
     * or it will return model as a string
     * @return string
     */
    public function messageKeyName()
    {
        if(isset($this->message))
        {
            return $this->message;
        }

        return 'model';
    }

    public function lang(Request $request,$locale) {        
        $request->session()->put('locale',$locale);
        return back();
    }
    
    public function respondSuccess($message,$id)
    {
        return $this->respond([
            'message' =>$message,
            'id' =>$id,
            'status_code' =>$this->getStatusCode()
        ]);
    } 

    public function error() {
        return view('site.pages.error.index');
    }

    public function welcome()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $services = Category::all();
		$solutions = Categ::all();
        $products = Product::where('status',1)->orderBy('_order','desc')->paginate(3);
        $check = Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->first();
        if($check != null){
            Visit::where('date',Carbon::parse($now)->format('d-m-Y'))->update(['number'=> $check->number + 1]);
        }elseif($check == null){
            Visit::create(['date'=> Carbon::parse($now)->format('d-m-Y') , 'number' => 1]);
        }
        $about = About::find(1);
        $sliders = Slider::where('status',1)->get();
        $category1 = Categ::find(1);
        $category2 = Categ::find(2);
        $category3 = Categ::find(3);
        $category4 = Categ::find(4);
        $category5 = Categ::find(5);
        $category6 = Categ::find(6);
        $articles = Blog::where('status',1)->orderBy('date','desc')->paginate(4);
        $reports = Blog::where('status',1)->where('type','Industry Reports')->orWhere('type','Reports')->orderBy('date','desc')->paginate(4);
        $events = Event::where('status',1)->orderBy('date','desc')->paginate(2);
        $researches = Research::where('status',1)->orderBy('date','desc')->paginate(10);
        $editorials = Blog::where('status',1)->where('type','Editorial')->orderBy('date','desc')->get();
        $ads = Advertising::where('status',1)->where('page','Home Page')->get();
        return view('site.pages.home.index',compact('editorials','reports','ads','events','researches','products','now','category1','category2','category3','category4','category5','category6','about','sliders','services','solutions','articles'));
    }

	public function services()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.services.index',compact('about','categories','now','services','solutions'));
    }

	public function service($id,$slug)
    {
        $about = About::find(1);
        $category = Category::find($id);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.service.index',compact('categories','about','category','services','solutions'));
    }

	public function sservice($id,$slug)
    {
        $about = About::find(1);
        $category = Service::find($id);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.service.details',compact('categories','about','category','services','solutions'));
    }
	

	public function solutions()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Categ::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.solutions.index',compact('about','categories','now','services','solutions'));
    }

	public function eventIgnITe()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Categ::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.contact.event',compact('about','categories','now','services','solutions'));
    }

	public function solution($id,$slug)
    {
        $about = About::find(1);
        $category = Categ::find($id);
        $categories = Categ::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.solution.index',compact('categories','about','services','solutions','category'));
    }

	public function ssolution($id,$slug)
    {
        $about = About::find(1);
        $category = Solution::find($id);
        $categories = Categ::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.solution.details',compact('categories','about','services','solutions','category'));
    }

    public function directory()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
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
        $category3 = Category::find(3);
        $category4 = Category::find(4);
        $articles = Blog::where('status',1)->paginate(6);
        $countries = Country::all();
        $ads = Advertising::where('status',1)->where('page','Directory')->get();
        return view('site.pages.directory.index',compact('ads','now','products','category1','category2','category3','category4','about','sliders','categories','articles','countries'));
    }

    public function about()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.about.index',compact('about','categories','now','services','solutions'));
    }

	public function serve()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.about.serve',compact('about','categories','now','services','solutions'));
    }

	public function partners()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.partners.index',compact('about','categories','now','services','solutions'));
    }

	public function customers()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.customers.index',compact('about','categories','now','services','solutions'));
    }

    public function policy()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.about.policy',compact('about','categories','now','services','solutions'));
    }

    public function guide()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.guide',compact('about','categories','now'));
    }
    
    public function terms()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.terms.index',compact('about','categories','now'));
    }

    public function forgetpassword()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.login.forgetpassword',compact('about','categories','now'));
    }
    
    public function forgetpasswordd(Request $request)
    {
        $user = User::where('email', $request->email)->first();
        if($user != null){
            $code = mt_rand(100000,1000000);
            User::where('email', $request->email)->update([
                'verify' => $code,
            ]);
            Mail::to($request->email)->send(new VerifyEmail($code),['code' => $code]);
            return redirect()->route('resetpassword',['email' => $request->email]);
        }elseif($user == null){
            return redirect()->route('validatepassword');
        }
    }
    
    public function resetpassword($email,Request $request)
    {
        $now = Carbon::now();
        $user = User::where('email', $request->email)->first();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.login.resetpassword',compact('about','categories','now','user'));
    }
    
    public function validatepassword(Request $request)
    {
        $now = Carbon::now();
        $user = User::where('email', $request->email)->first();
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.login.validatepassword',compact('about','categories','now','user'));
    }
    
    public function resetpasswordd(Request $request)
    {
        $user = User::find($request->user_id);
        if($user->verify == $request['otp']){
            User::where('id', $request->user_id)->update([
                'password' => Hash::make($request['password']),
            ]);
            return redirect()->route('signin');
        }
    }

    public function login()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
		$services = Category::all();
		$solutions = Categ::all();
        return view('site.pages.login.index',compact('about','categories','now','services','solutions'));
    }

    public function register()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        $countries = Country::all();
        return view('site.pages.register.index',compact('about','categories','now','countries'));
    }
    
    public function forms()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.forms',compact('about','categories'));
    }
    
    public function paris()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.paris',compact('about','categories'));
    }
    
    public function france()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.france',compact('about','categories'));
    }
    
    public function masters()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.masters',compact('about','categories'));
    }
    
    public function marketingMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $marketingMaster = About::find(8);
        return view('site.pages.about.marketingMaster',compact('about','categories','marketingMaster'));
    }
    
    public function educationMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $educationMaster = About::find(9);
        return view('site.pages.about.educationMaster',compact('about','categories','educationMaster'));
    }
    
    public function financialMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $financialMaster = About::find(10);
        return view('site.pages.about.financialMaster',compact('about','categories','financialMaster'));
    }
    
    public function businessMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $businessMaster = About::find(11);
        return view('site.pages.about.businessMaster',compact('about','categories','businessMaster'));
    }
    
    public function aiMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $aiMaster = About::find(12);
        return view('site.pages.about.aiMaster',compact('about','categories','aiMaster'));
    }
    
    public function hrmMaster()
    {
        $about = About::find(1);
        $categories = Category::all();
        $hrmMaster = About::find(13);
        return view('site.pages.about.hrmMaster',compact('about','categories','hrmMaster'));
    }
    
    public function financialDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $financialDiploma = About::find(20);
        return view('site.pages.about.financialDiploma',compact('about','categories','financialDiploma'));
    }
    
    public function supplyDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $supplyDiploma = About::find(21);
        return view('site.pages.about.supplyDiploma',compact('about','categories','supplyDiploma'));
    }
    
    public function businessPsychologyDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $businessPsychologyDiploma = About::find(22);
        return view('site.pages.about.businessPsychologyDiploma',compact('about','categories','businessPsychologyDiploma'));
    }
    
    public function educationDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $educationDiploma = About::find(23);
        return view('site.pages.about.educationDiploma',compact('about','categories','educationDiploma'));
    }
    
    public function dbaphd()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.phd',compact('about','categories'));
    }
    
    public function word()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.word',compact('about','categories'));
    }
    
    public function history()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.history',compact('about','categories'));
    }
    
    public function leadership()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.leadership',compact('about','categories'));
    }
    
    public function why()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.why',compact('about','categories'));
    }
    
    public function accreditations()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.accreditations',compact('about','categories'));
    }
    
    public function partnerships()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.partnerships',compact('about','categories'));
    }
    
    
    public function bba()
    {
        $about = About::find(1);
        $categories = Category::all();
        $bba = About::find(4);
        return view('site.pages.about.bba',compact('about','categories','bba'));
    }
    
    public function mba()
    {
        $about = About::find(1);
        $mba = About::find(2);
        $categories = Category::all();
        return view('site.pages.about.mba',compact('about','categories','mba'));
    }
    
    public function exclusivemba()
    {
        $about = About::find(1);
        $categories = Category::all();
        $mba = About::find(6);
        return view('site.pages.about.exclusivemba',compact('about','categories','mba'));
    }
    
    public function phd()
    {
        $about = About::find(1);
        $categories = Category::all();
        $phd = About::find(5);
        return view('site.pages.about.phd',compact('about','categories','phd'));
    }
    
    public function dba()
    {
        $about = About::find(1);
        $categories = Category::all();
        $dba = About::find(3);
        return view('site.pages.about.dba',compact('about','categories','dba'));
    }
    
    public function exclusivedba()
    {
        $about = About::find(1);
        $categories = Category::all();
        $dba = About::find(7);
        return view('site.pages.about.exclusivedba',compact('about','categories','dba'));
    }
    
    public function businessdiplomas()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.businessdiplomas',compact('about','categories'));
    }
    
    public function businessdiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $businessdiploma = About::find(14);
        return view('site.pages.about.businessdiploma',compact('about','categories','businessdiploma'));
    }
    
    public function hrbpDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.hrbpDiploma',compact('about','categories'));
    }
    
    public function project()
    {
        $about = About::find(1);
        $categories = Category::all();
        $project = About::find(19);
        return view('site.pages.about.project',compact('about','categories','project'));
    }
    
    public function hrDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $hrDiploma = About::find(15);
        return view('site.pages.about.hrDiploma',compact('about','categories','hrDiploma'));
    }
    
    public function marketingDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $marketingDiploma= About::find(16);
        return view('site.pages.about.marketingDiploma',compact('about','categories','marketingDiploma'));
    }
    
    public function digitalMarketing()
    {
        $about = About::find(1);
        $categories = Category::all();
        $digitalMarketing = About::find(17);
        return view('site.pages.about.digitalMarketing',compact('about','categories','digitalMarketing'));
    }
    
    public function entrepreneurshipDiploma()
    {
        $about = About::find(1);
        $categories = Category::all();
        $entrepreneurshipDiploma = About::find(18);
        return view('site.pages.about.entrepreneurshipDiploma',compact('about','categories','entrepreneurshipDiploma'));
    }
    
    public function professional()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.professional',compact('about','categories'));
    }
    
    public function tot()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.tot',compact('about','categories'));
    }
    
    public function intelligence()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.intelligence',compact('about','categories'));
    }
    
    public function leadershipmanagement()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.leadershipmanagement',compact('about','categories'));
    }
    
    public function studentLife()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.studentLife',compact('about','categories'));
    }
    
    public function policyProcedures()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.policyProcedures',compact('about','categories'));
    }
    
    
    public function transferCredits()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.transferCredits',compact('about','categories'));
    }
    
    public function universityPolicy()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.universityPolicy',compact('about','categories'));
    }
    
    public function alumni()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.alumni',compact('about','categories'));
    }
    
    public function internationalStudents()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.internationalStudents',compact('about','categories'));
    }
    
    public function expertise()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.expertise',compact('about','categories'));
    }
    
    public function innovation()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.innovation',compact('about','categories'));
    }
    
    public function guidance()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.guidance',compact('about','categories'));
    }
    
    public function studyAbroad()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.studyAbroad',compact('about','categories'));
    }
    
    public function learnFrench()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.learnFrench',compact('about','categories'));
    }
    
    public function joinPrograms()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.joinPrograms',compact('about','categories'));
    }
    
    public function researchPiu()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.researchPiu',compact('about','categories'));
    }
    
    public function researchAreas()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.researchAreas',compact('about','categories'));
    }
    
    public function laboratories()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.laboratories',compact('about','categories'));
    }
    
    public function researchSupport()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.researchSupport',compact('about','categories'));
    }
    
    public function recentPublications()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.recentPublications',compact('about','categories'));
    }
    
    public function sales()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.about.sales',compact('about','categories'));
    }
    
    
    public function messages()
    {
        $about = About::find(1);
        $categories = Category::all();
        $messages = Message::where('user_id', Auth::user()->id)->orderBy('created_at','desc')->get();
        return view('site.pages.messages.index',compact('messages','about','categories'));
    }
    
     public function inbox()
    {
        $about = About::find(1);
        $categories = Category::all();
        $messages = Message::where('user_id', Auth::user()->id)->where('type','inbox')->orderBy('created_at','desc')->get();
        return view('site.pages.messages.inbox.index',compact('messages','about','categories'));
    }
    
     public function outbox()
    {
        $about = About::find(1);
        $categories = Category::all();
        $messages = Message::where('user_id', Auth::user()->id)->where('type','outbox')->orderBy('created_at','desc')->get();
        return view('site.pages.messages.outbox.index',compact('messages','about','categories'));
    }
    
    function loadData(Request $request)
    {
        if($request->ajax())
        {
            if($request->id > 0)
            {
                $data = Product::where('id', '<', $request->id)->where('status', 1)->limit(12)->get();
            }
            else
            {
                $data = Product::where('status', 1)->limit(12)->get();
            }
            $newdata = Product::where('status', 1);
            $newcount= $data->count();
            $counter = $newdata->count();
            $output = '';
            $last_id = '';

            if(!$data->isEmpty())
            {
                foreach($data as $product)
                {
                    $colors = "";
                    foreach($product->colors as $p){
                        $colors .= '<button onclick="window.location='.route('product' , ['id' => $p->product_id]).';" class="pull-right">
                            <i class="la la-shopping-cart" style="color: {{$p->color}}; background-color: {{$p->color}}; border: 1px solid #000;"></i>
                        </button>';
                    }
                    $discount = "";
                    if($product->discount > 0){
                        $discount .= '<span>Sale '.$product->discount.'%</span>';
                    }
                    $features = "";
                    foreach($product->features as $f){
                        $features .= '<li>'.$f->translate(app()->getLocale(), true)->name.'</li>';
                    }
                    $output .= '
                    <div class="col-lg-4 col-md-4">
                        <div class="card">
                            <a href="'.route('product' , ['id' => $product->id]).'" title="">
                                <div class="img-block">
                                    <div class="overlay"></div>
                                    <img src="'.asset('public/images/products/'.$product->image).'" alt="" class="img-fluid">
                                    <div class="rate-info">
                                        <h5>'.$product->price.' LE</h5>
                                        '.$discount.'
                                    </div>
                                </div>
                            </a>
                            <div class="card-body">
                                <a href="'.route('product' , ['id' => $product->id]).'" title="">
                                    <h3>'.$product->translate(app()->getLocale(), true)->name.'</h3>
                                </a>
                                <ul>
                                    '.$features.'
                                </ul>
                            </div>
                            <div class="card-footer">
                                <form method="post" id="wishlist_products_'.$product->id.'" style="display: inline-block;">
                                    '.csrf_field().'
                                    <input type="hidden" name="product_id" value="'.$product->id.'">
                                    <button type="submit" class="pull-left">
                                        <i class="la la-heart-o"></i>
                                    </button>
                                </form>
                                <form method="post" id="products_'.$product->id.'" style="display: inline-block;">
                                    '.csrf_field().'
                                    <input type="hidden" name="product_id" value="'.$product->id.'">
                                    <button type="submit" class="pull-left"><i class="la la-shopping-cart"></i></button>
                                </form>
                                '.$colors.'
                            </div>
                            <a href="'.route('product' , ['id' => $product->id]) .'" title="" class="ext-link"></a>
                        </div>
                    </div>
                    ';
                    $last_id = $product->id;
                }
                if($counter > 12 && $newcount >= 12)
                $output .= '
                    <div class="col-lg-12" id="load_more">
                        <div class="load-more-posts">
                            <a type="button" name="load_more_button" class="btn2" data-id="'.$last_id.'" id="load_more_button"> Loading... </a>
                        </div>
                    </div>
                    ';
            }
            echo $output;
        }
    }

    public function products(Request $request)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $categories = Category::all();
        $products=Product::where('status',1)->paginate(12);
        return view('site.pages.search.index',['products'=>$products,'categories'=>$categories,'about'=>$about,'now'=>$now]);
    }
    
    public function seller()
    {
        $about = About::find(1);
        $categories = Category::all();
        $products=Product::where('status',1)->where('home',1)->get();
        return view('site.pages.search.index',['products'=>$products,'categories'=>$categories,'about'=>$about]);
    }

    public function product($id,$slug)
    {
        $about = About::find(1);
        $products = Product::where('status',1)->orderBy('created_at','desc')->paginate(4);
        $product = Product::find($id);
        $comments = ProductReview::where('product_id', $id)->count();
        $categories = Category::all();
        $sizes = Size::all();
        if($product != null)
        return view('site.pages.product.index',compact('sizes','product','products','comments','categories','about'));
        else
        return redirect()->back();
    }

    public function productCategory($id,$slug)
    {
        $about = About::find(1);
        $category = Category::find($id);
        $products = $category->products;
        $categories = Category::all();
        return view('site.pages.search.filter',compact('products','categories','about'));
    }

    public function blog()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->paginate(3);
        $news = Blog::where('status',1)->orderBy('created_at','desc')->paginate(10);
        $categories = Category::all();
        $types = Type::all();
        return view('site.pages.blog.index',compact('articles','about','categories','now','types','news'));
    }

    public function article($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Blog::find($id);
        $articles = Blog::where('status',1)->paginate(12);
        $news = Blog::where('status',1)->orderBy('created_at','desc')->paginate(10);
        $categories = Category::all();
        $types = Type::all();
        return view('site.pages.news.details',compact('articles','about','categories','now','types','news','article'));
    }

    public function articleCategory($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Blog::find($id);
        $articles = Blog::where('status',1)->where('type_id',$id)->paginate(3);
        $news = Blog::where('status',1)->orderBy('created_at','desc')->paginate(10);
        $categories = Category::all();
        $types = Type::all();
        return view('site.pages.news.index',compact('articles','about','categories','now','types','news'));
    }

    public function blogdetails()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->paginate(12);
        $categories = Category::all();
        return view('site.pages.article.index',compact('articles','about','categories','now'));
    }

    public function jobs()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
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
        return view('site.pages.jobs.index',compact('now','products','category1','category2','category3','category4','category5','category6','about','sliders','categories','articles'));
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

    public function findjob()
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
        return view('site.pages.jobs.findjob',compact('now','products','category1','category2','category3','category4','category5','category6','about','sliders','categories','articles'));
    }

    public function researches()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Research::where('status',1)->paginate(12);
        $researches = Research::where('status',1)->paginate(12);
        $cat_id = 0;
        $categories = Cat::all();
        return view('site.pages.researches.index',compact('articles','about','categories','now','researches','cat_id'));
    }
    
    public function researchCategory($id)
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Research::where('cat_id',$id)->paginate(12);
        $researches = Research::where('status',1)->paginate(12);
        $cat_id = $id;
        $categories = Cat::all();
        return view('site.pages.researches.index',compact('articles','about','categories','now','researches','cat_id'));
    }

    public function events()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $events = Event::where('status',1)->orderBy('date','desc')->paginate(6);
        $categories = Category::all();
        $ads = Advertising::where('status',1)->where('page','Events')->get();
        return view('site.pages.events.index',compact('events','about','categories','now','ads'));
    }

    public function event($id)
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $event = Event::find($id);
        $events = Event::where('status',1)->orderBy('date','desc')->paginate(6);
        $categories = Category::all();
        $ads = Advertising::where('status',1)->where('page','Events')->get();
        return view('site.pages.events.details',compact('events','about','categories','now','ads','event'));
    }
    
    public function allevents()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $events = Event::where('status',1)->orderBy('date','desc')->paginate(12);
        $categories = Categ::all();
        $ads = Advertising::where('status',1)->where('page','Events')->get();
        return view('site.pages.events.all',compact('events','about','categories','now','ads'));
    }
    
    public function news()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->paginate(3);
        $news = Blog::where('status',1)->orderBy('created_at','desc')->paginate(10);
        $categories = Category::all();
        $types = Type::all();
        return view('site.pages.news.index',compact('articles','about','categories','now','types','news'));
    }
    
    public function editorials()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $interviews = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $editorials = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $experts = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $reports = Blog::where('status',1)->where('type','Reports')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $trending = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('hits','desc')->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','News')->get();
        return view('site.pages.news.editorials',compact('articles','about','categories','sliders','now','trending','ads','interviews','editorials','experts','reports'));
    }
    
    public function reports()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->where('type','Industry Reports')->orWhere('type','Reports')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $interviews = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $editorials = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $experts = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $reports = Blog::where('status',1)->where('type','Reports')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $trending = Blog::where('status',1)->where('type','Reports')->where('date','!=',null)->orderBy('hits','desc')->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','News')->get();
        return view('site.pages.news.reports',compact('articles','about','categories','sliders','now','trending','ads','interviews','editorials','experts','reports'));
    }
    
    public function expert()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $interviews = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $editorials = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $experts = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $reports = Blog::where('status',1)->where('type','Reports')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $trending = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('hits','desc')->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','News')->get();
        return view('site.pages.news.experts',compact('articles','about','categories','sliders','now','trending','ads','interviews','editorials','experts','reports'));
    }
    
    public function interviews()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $interviews = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $editorials = Blog::where('status',1)->where('type','Editorial')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $experts = Blog::where('status',1)->where('type','Expert')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $reports = Blog::where('status',1)->where('type','Reports')->where('date','!=',null)->orderBy('date','desc')->paginate(4);
        $trending = Blog::where('status',1)->where('type','Interviews')->where('date','!=',null)->orderBy('hits','desc')->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','News')->get();
        return view('site.pages.news.interviews',compact('articles','about','categories','sliders','now','trending','ads','interviews','editorials','experts','reports'));
    }
    
    public function factorysearch(Request $request)
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        if($request->factory != null){
            $city = $request->city;
            $now = Carbon::now();
            $about = About::find(1);
            $category = Category::find($request->category);
            $factories = Factory::where('name',$request->factory)->get();
            $categories = Category::all();
            $countries = Country::all();
            return view('site.pages.directory.search',compact('factories','about','categories','now','countries','city'));
        }elseif($request->factory == null){
            $city = $request->city;
            $now = Carbon::now();
            $about = About::find(1);
            $category = Category::find($request->category);
            $factories = $category->factories()->get();
            $categories = Category::all();
            $countries = Country::all();
            return view('site.pages.directory.all',compact('factories','about','categories','now','countries','city'));
        }
    }
    
    public function allnews()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        //$articles = Blog::where('status',1)->where('type','News')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $articles = Blog::whereHas('translations', function ($query) {
             $query->where('name','!=',null);
         })->where('type',"News")->orderBy('date','desc')->paginate(20);

        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }
    
    public function alleditorials()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        //$articles = Blog::where('status',1)->where('type','News')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $articles = Blog::whereHas('translations', function ($query) {
             $query->where('name','!=',null);
         })->where('type','Editorial')->orderBy('date','desc')->paginate(20);

        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }
    
    public function allinterviews()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        //$articles = Blog::where('status',1)->where('type','News')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $articles = Blog::whereHas('translations', function ($query) {
             $query->where('name','!=',null);
         })->where('type','Interviews')->orderBy('date','desc')->paginate(20);

        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }
    
    public function allreports()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        //$articles = Blog::where('status',1)->where('type','News')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $articles = Blog::whereHas('translations', function ($query) {
             $query->where('name','!=',null);
         })->where('type','Industry Reports')->orWhere('type','Reports')->orderBy('date','desc')->paginate(20);

        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }
    
    public function allexperts()
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        //$articles = Blog::where('status',1)->where('type','News')->where('date','!=',null)->orderBy('date','desc')->paginate(20);
        $articles = Blog::whereHas('translations', function ($query) {
             $query->where('name','!=',null);
         })->where('type','Expert')->orderBy('date','desc')->paginate(20);

        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }
    
    public function searchnews(Request $request)
    {
        \Artisan::call('view:clear');
        \Artisan::call('cache:clear');
        \Artisan::call('logs:clear');
        $now = Carbon::now();
        $about = About::find(1);
        $search = $request->input('search');
        $articles = Blog::orderBy('date','desc')->whereTranslationLike('name', '%' . $search . '%')
        ->orWhereTranslationLike('header', '%' . $search . '%')
        ->paginate(100);
        
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.news.all',compact('articles','about','categories','sliders','now'));
    }


    public function editorial()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $articles = Blog::where('status',1)->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        return view('site.pages.blog.index',compact('articles','about','categories','sliders','now'));
    }
    
    public function factory()
    {
        $now = Carbon::now();
        $about = About::find(1);
        $article = Factory::find(6);
        $articles = Blog::where('status',1)->paginate(12);
        $categories = Category::all();
        $sliders = Slider::where('status',1)->get();
        $ads = Advertising::where('status',1)->where('page','Directory')->get();
        return view('site.pages.directory.details',compact('ads','articles','article','about','categories','sliders','now'));
    }

    
    public function gallery()
    {
        $about = About::find(1);
        $images = Gallery::all();
        $categories = Category::all();
        return view('site.pages.gallery.index',compact('images','about','categories'));
    }
    
    public function admission()
    {
        $about = About::find(1);
        $categories = Category::all();
        return view('site.pages.admission.index',compact('about','categories'));
    }

}
