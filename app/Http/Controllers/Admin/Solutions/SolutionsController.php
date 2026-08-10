<?php

namespace App\Http\Controllers\Admin\Solutions;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Solution\StoreSolutionRequest;
use App\Http\Requests\Solution\UpdateSolutionRequest;
use App\Helpers\SolutionHelper;
use App\Helpers\Uploader;
use App\Solution;
use App\Categ;
use Illuminate\Http\Request;
use Auth;

class SolutionsController extends MainController
{
    public $model = Solution::class;

    public function insert(StoreSolutionRequest $request){
        $solution = SolutionHelper::addSolution($request);
        if($solution){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateSolutionRequest $request){
        $id = $request->id;
        $solution = SolutionHelper::editSolution($request,$id);
        if($solution){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $solutions = Solution::orderBy('created_at','desc')->get();
        return view('admin.pages.solutions.index.index', compact('solutions'));
    }

    public static function add(){
        $categories = Categ::all();
        return view('admin.pages.solutions.add.index',compact('categories'));
    }

    public static function edit($id){
        $categories = Categ::all();
        $solution = Solution::find($id);
        if($solution)
        return view('admin.pages.solutions.edit.index', compact('solution','categories')); 
        else
        return redirect('/admin/solutions');
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$solution = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Solution::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function activateSolution($id){
        $solution = Solution::where('id',$id)->update(['status'=>'1']);
        return redirect()->back();
    }
    
    public function deactivateSolution($id){
        $solution = Solution::where('id',$id)->update(['status'=>'0']);
        return redirect()->back();
    }
}