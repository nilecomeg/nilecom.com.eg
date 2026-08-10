<?php

namespace App\Http\Controllers\Admin\Products;

use App\Http\Controllers\Admin\MainController;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Helpers\ProductHelper;
use App\Helpers\Uploader;
use App\ProductColor;
use App\Product;
use App\Category;
use App\Feature;
use App\Size;
use App\ProductGallery;
use Illuminate\Http\Request;
use Auth;

class ProductsController extends MainController
{
    public $model = Product::class;

    public function insert(StoreProductRequest $request){
        $product = ProductHelper::addProduct($request);
        if($product){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function update(UpdateProductRequest $request){
        $id = $request->id;
        $product = ProductHelper::editProduct($request,$id);
        if($product){
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.update',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
        return json_encode($this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.fail',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public static function index(){
        $products = Product::orderBy('created_at','desc')->get();
        return view('admin.pages.products.index.index', compact('products'));
    }

    public static function add(){
        $categories = Category::all();
        $features = Feature::all();
        $sizes = Size::all();
        return view('admin.pages.products.add.index',compact('categories','features','sizes'));
    }

    public static function gallery($id){
        $gallery = ProductGallery::where('product_id',$id)->get();
        $product = Product::find($id);
        $products = Product::orderBy('created_at','desc')->get();
        return view('admin.pages.products.index.gallery', compact('product','gallery','products')); 
    }

    public static function colors($id){
        $product = Product::find($id);
        $colors = ProductColor::where('color_id','=',$id)->get();
        $products = Product::all();
        if($product)
        return view('admin.pages.products.index.colors', compact('product','colors','products')); 
        else
        return redirect('/admin/products');
    }

    public static function edit($id){
        $categories = Category::all();
        $features = Feature::all();
        $product = Product::find($id);
        $sizes = Size::all();
        if($product)
        return view('admin.pages.products.edit.index', compact('product','categories','features','sizes')); 
        else
        return redirect('/admin/products');
    }

    public function destroy(Request $request){
        $id = $request->input('id');
        if (!$product = ($this->model)::find($id)) {
            return $this->respondBadRequest(trans('messages.'.$this->messageKeyName().'.notFound',['model' => class_basename(get_class(new $this->model))]));
        }
        Product::where('id',$id)->delete();
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.destroy',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function addImages(Request $request) {
        $id = $request->product_id;
        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        if ($file) {
            $path = public_path('images/gallery/');
            $image = Uploader::upload($file,$path);
            $gallery = new ProductGallery();
            $gallery->image = $image;
            $gallery->extension = $extension;
            $gallery->product_id = $id;
            $gallery->save();
        }
    }

    function removeImages($id){
        ProductGallery::where('id','=',$id)->delete();
        return redirect()->back();
    }

    public function addColor(Request $request) {
        $products = Product::all();
        ProductColor::where('color_id',$request->product_id)->delete();
        foreach($products as $product) {
            if($request["product_".$product->id] == 1)
            ProductColor::create([
                "color_id" => $request["product_id"],
                "color" => $request["color_".$product->id],
                "product_id" => $request["color_id_".$product->id],
            ]);
        }
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.store',[
            'model' => class_basename(get_class(new $this->model))
        ])));
    }

    public function activateProduct($id){
        $product = Product::where('id',$id)->update(['status'=>'1']);
        return redirect()->back();
    }
    
    public function deactivateProduct($id){
        $product = Product::where('id',$id)->update(['status'=>'0']);
        return redirect()->back();
    }
}