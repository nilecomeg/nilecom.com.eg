<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\Response as illuminateResponse;
use Gloudemans\Shoppingcart\Facades\Cart;
use Illuminate\Http\Request;
use App\Trip;
use App\Code;
use App\City;
use App\Station;
use App\TripSeat;


class Controller extends BaseController
{
    use AuthorizesRequests, DispatchesJobs, ValidatesRequests;

    protected $statusCode = 200;

    public function error() {
        return view('site.pages.error.index');
    }

    public function welcome()
    {
        $cities = City::all(); 
        return view('site.pages.home.index',compact('cities'));
    }

    public function about()
    {
        return view('site.pages.about.index');
    }

    public function find()
    {
        $cities = City::all(); 
        return view('site.pages.find.index',compact('cities'));
    }

    public function guide()
    {
        return view('site.pages.guide.index');
    }

    public function trips()
    {
        $cities = City::all(); 
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();
        $trips = Trip::where('status',1)->paginate(4);
        $count = $trips->count();
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }

    public function firstClass()
    {
        $cities = City::all(); 
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();
        $trips = Trip::where('status',1)->where('category','First Class')->paginate(4);
        $count = $trips->count();
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }

    public function vip()
    {
        $cities = City::all(); 
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();
        $trips = Trip::where('status',1)->where('category','VIP')->paginate(4);
        $count = $trips->count();
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }

    public function business()
    {
        $cities = City::all(); 
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();
        $trips = Trip::where('status',1)->where('category','Business')->paginate(4);
        $count = $trips->count();
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }

    public function search(Request $request)
    {
        $cities = City::all(); 
        $from = $request->input('from');
        $to = $request->input('to');
        $date = $request->input('date');
        $persons = $request->input('persons');
        $pets = $request->input('pets');
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();
        $trips = (new \App\Trip)->newQuery();
        
        if($from != null){
            $trips->where('city1_id',$from);
        }
        if($to != null){
            $trips->where('city2_id',$to);
        }
        if($date != null){
            $trips->where('date',$date);
        }
        if($persons > 0){
            $trips->where('persons','>=',$persons);
        }
        if($pets > 0){
            $trips->where('pets','>=',$pets);
        }
        //$trips->appends(Request::all())->links();
        $trips = $trips->where('status',1)->paginate(4);
        $trips->appends (['from' => $from,'to' => $to,'date' => $date,'persons' => $persons,'pets' => $pets]);
        $count = $trips->count();
        //$trips->appends();
        //$trips = Trip::where('city1_id',$from)->where('city2_id',$to)->where('date',$date)->where('persons','>=',$persons)->where('pets','>=',$pets)->paginate(4);
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }


    public function advancedSearch(Request $request)
    {
        $cities = City::all(); 
        $from = $request->input('from');
        $to = $request->input('to');
        $min = $request->input('min');
        $max = $request->input('max');
        $persons = $request->input('persons');
        $pets = $request->input('pets');
        $first = Trip::where('status',1)->where('category','First Class')->count();
        $vip = Trip::where('status',1)->where('category','VIP')->count();
        $business = Trip::where('status',1)->where('category','Business')->count();

        $trips = (new \App\Trip)->newQuery();
        
        if($from != null){
            $trips->where('city1_id',$from);
        }
        if($to != null){
            $trips->where('city2_id',$to);
        }
        if($min > 0){
            $trips->where('price','>=',$min);
        }
        if($max > 0){
            $trips->where('price','<=',$max);
        }
        if($persons > 0){
            $trips->where('persons','>=',$persons);
        }
        if($pets > 0){
            $trips->where('pets','>=',$pets);
        }
        $trips = $trips->where('status',1)->paginate(4);
        $trips->appends (['from' => $from,'to' => $to,'persons' => $persons,'pets' => $pets,'min' => $min,'max' => $max]);
        $count = $trips->count();
        return view('site.pages.search.index',compact('trips','first','vip','business','cities','count'));
    }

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
            'status_code' =>$this->getStatusCode()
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
}
