<?php

namespace App\Http\Controllers\Admin\Categories;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Category\StoreCategoryRequest;
use App\Http\Requests\Category\UpdateCategoryRequest;
use App\Helpers\CategoryHelper;
use App\Category;
use Illuminate\Http\Request;
use Auth;

class CategoriesController extends MainController
{
    public $model = Category::class;

    public function insert(StoreCategoryRequest $request){
        $category = CategoryHelper::addCategory($request);
        if($category){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function update(UpdateCategoryRequest $request){
        $id = $request->id;
        $category = CategoryHelper::editCategory($request,$id);
        if($category){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public static function index(){
        $categories = Category::all();
        if(Auth::user()->role == 'admin')
        return view('admin.pages.categories.index.index', compact('categories'));
        else
        return redirect()->back();
    }

    public static function add(){
        if(Auth::user()->role == 'admin')
        return view('admin.pages.categories.add.index');
        else
        return redirect()->back();
    }

    public static function edit($id){
        if(Auth::user()->role == 'admin'){
            $category = Category::find($id);
            if($category)
            return view('admin.pages.categories.edit.index', compact('category')); 
            else
            return redirect('/admin/categories');
        }else{
            return redirect()->back();
        }
        
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$category = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Category::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}