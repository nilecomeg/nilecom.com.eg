<?php

namespace App\Helpers;

use App\Product;
use App\ProductFeature;
use App\ProductSize;
use App\CategoryProduct;
use App\ProductCategory;
use App\Helpers\Uploader;
use App\Helpers\Request as RequestHelper;

class ProductHelper{
	
	public static function addProduct($request)
	{
        $file = $request->file('image');
        $path = public_path('images/products');
        $product = Product::create(RequestHelper::mergeTransAttrs($request));
        if($product){
            $categories = $request->categories;
            if($categories != null) {
                foreach($categories as $category){
                    $p_c1 = CategoryProduct::where('product_id',$product->id)->where('category_id',$category)->count();
                    $p_c2 = ProductCategory::where('product_id',$product->id)->where('category_id',$category)->count();
                    if($p_c1 == 0 && $p_c2 == 0){
                        CategoryProduct::create([
                            'product_id' => $product->id,
                            'category_id' => $category,
                        ]);
                        ProductCategory::create([
                            'product_id' => $product->id,
                            'category_id' => $category,
                        ]);
                    }
                }
            }
            $features = $request->features;
            if($features != null) {
                foreach($features as $feature){
                    $p_f = ProductFeature::where('product_id',$product->id)->where('feature_id',$feature)->count();
                    //dd($p_f);
                    if($p_f == 0){
                        //dd($p_f);
                        ProductFeature::create([
                            'product_id' => $product->id,
                            'feature_id' => $feature,
                        ]);
                    }
                }
            }
            $sizes = $request->sizes;
            if($sizes != null) {
                foreach($sizes as $size){
                    ProductSize::create([
                        'product_id' => $product->id,
                        'size_id' => $size,
                    ]);
                }
            }
            if($file != null){
                $image = Uploader::upload($file,$path);
                Product::where('id',$product->id)->update([
                    'image' => $image,
                ]);
                return ['data' => $product];
            }
        }       
	}

    public static function editProduct($request,$id)
	{		
		if($product = Product::find($id)) {
            $file = $request->file('image');
            $path = public_path('images/products');
            $product->update(RequestHelper::mergeTransAttrs($request));
            if($product){
                CategoryProduct::where('product_id',$id)->delete();
                ProductCategory::where('product_id',$id)->delete();
                $categories = $request->categories;
                if($categories != null) {
                    foreach($categories as $category){
                        CategoryProduct::create([
                            'product_id' => $product->id,
                            'category_id' => $category,
                        ]);
                        ProductCategory::create([
                            'product_id' => $product->id,
                            'category_id' => $category,
                        ]);
                    }
                }
                ProductFeature::where('product_id',$id)->delete();
                $features = $request->features;
                if($features != null) {
                    foreach($features as $feature){
                        ProductFeature::create([
                            'product_id' => $product->id,
                            'feature_id' => $feature,
                        ]);
                    }
                }
                ProductSize::where('product_id',$id)->delete();
                $sizes = $request->sizes;
                if($sizes != null) {
                    foreach($sizes as $size){
                        ProductSize::create([
                            'product_id' => $product->id,
                            'size_id' => $size,
                        ]);
                    }
                }
                if($request->hasFile('image')){
                    $image = Uploader::upload($file,$path);
                    Product::where('id',$product->id)->update([
                        'image' => $image,
                    ]);
                }
                return ['data' => $product];
            }       
		}
	}
}