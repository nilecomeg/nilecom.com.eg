<?php

namespace App\Http\Controllers\Admin\DocumentTypes;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\DocumentTypes\StoreDocumentTypeRequest;
use App\Http\Requests\DocumentTypes\UpdateDocumentTypeRequest;
use App\Helpers\DocumentTypeHelper;
use App\DocumentType;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;
use Auth;

class DocumentTypesController extends MainController
{
    public $model = DocumentType::class;

    public function insert(StoreDocumentTypeRequest $request){
        $document = DocumentTypeHelper::addDocumentType($request);
        if($document)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateDocumentTypeRequest $request){
        $id = $request->id;
        $document = DocumentTypeHelper::editDocumentType($request,$id);
        if($document)
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $documents = DocumentType::all();
        return view('admin.pages.documents.index.index', compact('documents'));
        
        }
    }

    public static function add(){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else
        return view('admin.pages.documents.add.index');
    }

    public static function edit($id){
        if(Auth::user()->role == "guest"){
            return redirect()->route('welcome');
        }else{
        $document = DocumentType::find($id);
        if($document)
        return view('admin.pages.documents.edit.index', compact('document'));
        else
        return redirect('/admin/documenttypes');
        }
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$document = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        DocumentType::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
                'model' => class_basename(get_class(new $this->model))
            ])));
    }
}