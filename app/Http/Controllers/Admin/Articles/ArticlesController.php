<?php

namespace App\Http\Controllers\Admin\Articles;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Article\StoreArticleRequest;
use App\Http\Requests\Article\UpdateArticleRequest;
use Illuminate\Support\Str;
use App\Helpers\Uploader;
use App\Helpers\ArticleHelper;
use App\Country;
use App\Blog;
use App\Type;
use Illuminate\Http\Request;
use Auth;
use Carbon;

class ArticlesController extends MainController
{
    public $model = Blog::class;

    public function insert(StoreArticleRequest $request){
        $article = ArticleHelper::addArticle($request);
        if($article)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateArticleRequest $request){
        $id = $request->id;
        $article = ArticleHelper::editArticle($request,$id);
        if($article)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $articles = Blog::orderBy('date','desc')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }

    public static function add(){
        $now = Carbon::now();
        $groups = Type::all();
        $countries = Country::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.add.index', compact('groups','now','countries'));
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $article = Blog::find($id);
            $countries = Country::all();
            if($article){
                $groups = Type::all();
                return view('admin.pages.articles.edit.index', compact('article','groups','countries'));
            }else{
                return redirect('/admin/articles');
            }
        }else{
            return redirect()->back();
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$article = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Blog::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function publish($id){
        if ($article = ($this->model)::find($id)) {
            $article->status = 1;
            $article->save();
            return redirect()->back();
        }
    }

    public function unpublish($id){
        if ($article = ($this->model)::find($id)) {
            $article->status = 0;
            $article->save();
            return redirect()->back();
        }
    }

    public static function published(Request $request){
        $articles = Blog::where('status', 1)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function news(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'News')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function editorial(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Editorial')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function interview(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Interviews')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function expert(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Expert')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function reports(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Reports')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function industry(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Industry Reports')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function blog(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Blog')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }
    
    public static function press(Request $request){
        $articles = Blog::where('status', 1)->where('type', 'Press Release')->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }

    public static function unpublished(Request $request){
        $articles = Blog::where('status', 0)->get();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.articles.index.index', compact('articles'));
        else
        return redirect()->back();
    }

    public function imageCrop(Request $request){
        if($request->ajax())
        {
            $image_data = $request->image;
            $image_array_1 = explode(";", $image_data);
            $image_array_2 = explode(",", $image_array_1[1]);
            $data = base64_decode($image_array_2[1]);
            $image_name = time() . '.png';
            $upload_path = public_path('images/articles/' . $image_name);
            file_put_contents($upload_path, $data);
            return response()->json(['name' => $image_name]);
        }
    }

    public function done(Request $request){
        $id = $request->input('id');
        ArticleReport::where('id',$id)->update([
            'status' => 1,
        ]);
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.done',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function ignore(Request $request){
        $id = $request->input('id');
        ArticleReport::where('id',$id)->update([
            'status' => 2,
        ]);
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.ignore',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function editorUpload(Request $request)
    {
        $input_file = 'file';
        if (request()->hasFile($input_file)) {
            $file = request()->file($input_file);
            if (!empty($file)) {
                $filename = rand(0, 20000) . time() . '.' . $file->getClientOriginalExtension();
                $destinationPath = public_path('images/articles/');
                $image_url = asset('images/articles/' . $filename);
                $upload_success = $file->move($destinationPath, $filename);
                if ($upload_success) {
                    echo $image_url;
                }
            }else{
                echo 'error';
            }
        } else {
            echo '{"status":"error"}';
        }
    }
}