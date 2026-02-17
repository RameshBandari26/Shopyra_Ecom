<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Products;

use App\Models\Cart;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    /**
     * Show the application dashboard.
     */
    public function index()
    {
        return view('admin.index');
    }

    public function home()
    {
        $products=Products::paginate(8);
        if(Auth::id()){
            $cart_count=Cart::where('user_id',Auth::user()->id)->count();
            return view('home.index',compact('products','cart_count'));
        }
        return view('home.index',compact('products'));
    }

    public function login_home()
    {
        $products=Products::all();
        if(Auth::id()){
             $cart_count=Cart::where('user_id',Auth::user()->id)->count();
             return view('home.index',compact('products','cart_count'));
        }
        else{
            $cart_count="";
        }
        return view('home.index',compact('products','cart_count'));
    }

    public function product_details($id){
        $product=Products::find($id);
        if(Auth::id()){
            $cart_count=Cart::where('user_id',Auth::user()->id)->count();
            return view('home.product_details',compact('product','cart_count'));
        }
        return view('home.product_details',compact('product'));
    }

    public function add_to_cart($id){
        $product_id=$id;
        $user_id=Auth::user()->id;
        $cart=new Cart;
        $cart->user_id=$user_id;
        $cart->product_id=$product_id;
        $cart->save();
        toastr()->timeOut(5000)->closeButton()->success('Product Added to Cart Successfully');
        return redirect()->back();

    }

    public function mycart(){

        if(Auth::id()){
            $cart_count=Cart::where('user_id',Auth::user()->id)->count();
            $cart=Cart::where('user_id',Auth::user()->id)->get();

          
        }

        return view('home.mycart',compact('cart_count','cart'));
    }

    
}
