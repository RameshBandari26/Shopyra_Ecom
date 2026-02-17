<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Products;
use Illuminate\Http\Request;
use PhpParser\Builder\Function_;

use function Flasher\Toastr\Prime\toastr;

class AdminController extends Controller
{
    public function view_category(){
        $data=Category::all();
        return view('admin.category',['data'=>$data]);
    }

    public function add_category(Request $request){
        $category=new Category();
        $category->category_name=$request->category;
        $category->save();
        toastr()->timeOut(10000)->closeButton()->success('Category Added Successfully');
        return redirect()->back();
    }

    public Function delete_category($id){
        $data=Category::find($id);
        $data->delete();
        toastr()->timeOut(10000)->closeButton()->success($data->category_name . ' Category Deleted Successfully');
        return redirect()->back();
    }

    public function edit_category($id){
        $data=Category::find($id);
        return view('admin.update_category',compact('data'));
    }

    public function update_category(Request $request,$id){
        $data=Category::find($id);
        $data->category_name=$request->category;
        $data->save();
        toastr()->timeOut(10000)->closeButton()->success($data->category_name . ' Category Updated Successfully');
        return redirect('/view_category');
    }

    public function add_products(){
        $categories=Category::all();
        return view('admin.add_products',compact('categories'));
    }

    public function upload_product(Request $request){
        $product=new Products();
        $product->title=$request->title;
        $product->description=$request->description;
        $product->price=$request->price;
        $product->quantity=$request->quantity;
        $product->category=$request->category;

        $image=$request->image;
        if($image){
            $imagename=time().'.'.$image->getClientOriginalExtension();
            $image->move('products',$imagename);
            $product->image=$imagename;
        }
        $product->save();
        toastr()->timeOut(10000)->closeButton()->success('Product Added Successfully');
        return redirect()->back();
    }

    public function view_products(){
        $products=Products::paginate(3)->onEachSide(0);
        return view('admin.view_products',compact('products'));
    }

    public function delete_product($id){
        $product=Products::find($id);

        if ($product && $product->image) {

        $image_path = public_path('products/' . $product->image);

        if (file_exists($image_path) && is_file($image_path)) {
            unlink($image_path);
        }
    }

    if ($product) {
        $product->delete();
        toastr()->timeOut(10000)->closeButton()->success('Product Deleted Successfully');
    }
        return redirect()->back();
    }

    public function edit_product($id){
        $product=Products::find($id);
        $categories=Category::all();
        return view('admin.update_product',compact('product','categories'));
    }

    public function update_product(Request $request,$id){
        $product=Products::find($id);
        $product->title=$request->title;
        $product->description=$request->description;
        $product->price=$request->price;
        $product->quantity=$request->quantity;
        $product->category=$request->category;

        $image=$request->image;
        if($image){

            $current_image = $request->currentImage;
            $image_path = public_path('products/' . $current_image);

            if ($current_image && file_exists($image_path)) {
                unlink($image_path);
            }

            $imagename=time().'.'.$image->getClientOriginalExtension();
            $image->move('products',$imagename);
            $product->image=$imagename;
        }
        $product->save();
        toastr()->timeOut(10000)->closeButton()->success('Product Updated Successfully');
        return redirect('/view_products');
    }

    public function search_product(Request $request){
        $search=$request->search;
        $products=Products::where('title','LIKE',"%$search%")->orWhere('category','LIKE',"%$search%")->paginate(3)->onEachSide(0);
        return view('admin.view_products',compact('products'));
    }

}
