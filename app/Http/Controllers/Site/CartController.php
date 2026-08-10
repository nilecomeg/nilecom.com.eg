<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\MainController;
use App\Http\Requests\Contact\StoreContactRequest;
use App\Http\Requests\Cart\CartRequest;
use Gloudemans\Shoppingcart\Facades\Cart;
use Config;
use Illuminate\Http\Request;
use App\Product;
use App\Category;
use App\About;
use App\Size;

class CartController extends MainController
{
    public $model = Cart::class;

    public function cart()
    {
        $about = About::find(1);
        $cart = Cart::content();
        $total = Cart::total();
        $subtotal = Cart::subtotal();
        $tax = Cart::tax();
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        $categories = Category::all();
        $sizes = Size::all();
        return view('site.pages.cart.index', compact('sizes','cart','total','subtotal','tax','about','categories'));
    }

    public function AddToCart(Request $request)
    {
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        $quantity = 1;
        $id = $request->product_id;
        $product = Product::find($id);
        $cart_id = mt_rand(1000000000, 9999999999);
        $total = $product->price;
        Product::where('id',$id)->update(['stock'=> $product->stock - 1]);
        if (Config::get('app.locale') == 'en'){
            $name_en = $product->translate('en', true)->name;
            $cart = Cart::add($cart_id, $name_en, $quantity, $total,$product->id,['size' => $request->size,'description' => $product->image]);
            if($cart)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.cart',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }elseif(Config::get('app.locale') == 'ar'){
            $name_ar = $product->translate('ar', true)->name;
            $cart = Cart::add($cart_id, $name_ar, $quantity, $total,$product->id,['size' => $request->size,'description' => $product->image]);
            if($cart)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.cart',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function AddToWishlist(Request $request)
    {
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        $quantity = 1;
        $id = $request->product_id;
        $product = Product::find($id);
        $cart_id = mt_rand(1000000000, 9999999999);
        $total = $product->price;
        if (Config::get('app.locale') == 'en'){
            $name_en = $product->translate('en', true)->name;
            $cart = Cart::instance('wishlist')->add($cart_id, $name_en, $quantity, $total,$id,['size' => $product->image,'description' => $product->image]);
            //Cart::setTax($cart_id, 14);
            if($cart)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.wishlist',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }elseif(Config::get('app.locale') == 'ar'){
            $name_ar = $product->translate('ar', true)->name;
            $cart = Cart::instance('wishlist')->add($cart_id, $name_ar, $quantity, $total,$id,['size' => $product->image,'description' => $product->image]);
            //Cart::setTax($cart_id, 14);
            if($cart)
            return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.wishlist',[
                'model' => class_basename(get_class(new $this->model))
            ])));
        }
    }

    public function RemoveFromCart($id,Request $request){
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        $cart = Cart::get($id);
        $product_id = (integer)$cart->weight;
        $product = Product::find($product_id);
        $quantity = (integer)$cart->qty;
        $new_qty = $product->stock + $quantity;
        Product::where('id',$product_id)->update(['stock'=> $new_qty]);
        Cart::remove($id);
        return redirect()->back();
    }

    public function RemoveFromWishlist($id){
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        Cart::instance('wishlist')->remove($id);
        return redirect()->back();
    }

    public function UpdateCart(Request $request){
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        $id = $request->rowId;
        $cart = Cart::get($id);
        $product_id = (integer)$cart->weight;
        $product = Product::find($product_id);
        $quantity = $request->quantity -1;
        $new_qty = $product->stock - $quantity;
        Product::where('id',$product_id)->update(['stock'=> $new_qty]);
        Cart::update($id, ['options'  => ['size' => $request->size ,'description' => $request->description]]); 
        if($request->quantity > 1){
            Cart::update($id, $request->quantity);
        }
        return json_encode($this->respondWithSuccess(trans('messages.'.$this->messageKeyName().'.updateCart',[
            'model' => class_basename(get_class(new Cart))
        ])));
    }
    
    public function crash(){
        $about = About::find(1);
        Cart::setGlobalTax($about->taxes);
        Cart::destroy();
        return redirect()->back();
    }
}
