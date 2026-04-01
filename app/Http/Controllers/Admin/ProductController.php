<?php

namespace App\Http\Controllers\Admin;

use App\Category;
use App\Subcategory;
use App\Type;
use App\Http\Controllers\Controller;
use App\Product;
use App\ProductPrice;
use App\ProductFeature;
use App\ProductImage;
use App\ProductSpecification;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function list()
    {
        $products = Product::with('category', 'subcategory', 'type')->orderBy('id', 'desc')->get();
        $categories = Category::orderBy('id', 'asc')->get();
        $subcategories = Subcategory::orderBy('id', 'asc')->get();
        $types = Type::orderBy('id', 'asc')->get();

        return view('admin.product.product_list')->with([
            'products' => $products,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'types' => $types
        ]);
    }

    public function save(Request $request)
    {
        if($request->has('thumbnail')){
            $folder = 'product/';   
           $thumbnail = $this->upload_image('IMG', $folder, $request->thumbnail);
             // $request->thumbnail->move(public_path('/storage/product/home'), $thumbnail);

        }else{
            $thumbnail = null;
        }

        $slug = $this->getUniqueSlug($request->name, 'product');
        
        $new = new Product();
        $new->slug = $slug;
        $new->category_id = $request->category_id;
        $new->subcategory_id = $request->subcategory_id;
        $new->type_id = $request->type_id;
        $new->gst = $request->gst ? $request->gst : 0;
        $new->name = $request->name;
        $new->thumbnail = $thumbnail;
        $new->description = $request->description;
        $new->show_in_home = $request->show_in_home;
        $new->average_ratings = 0;
        $new->ratings_count = 0;
        $new->status = "Active";
        $new->save();


     //   $new1 = new ProductImage();
    //    $new1->product_id          = $new->id;
     //   $new1->image               = $thumbnail;
    //    $new1->display_order       = "1";
    //    $new1->status              = "Active";
    //    $new1->save();

       

        Toastr::success('Product Added, Now add Images');
        return redirect(route('product.edit', [ 'id' => $new->id, 'tab' => 'image' ]));
    }

    public function edit($id, $tab)
    {
        $product = Product::with('category')->where('id', $id)->first();
        $categories = Category::orderBy('id', 'asc')->get();
        $subcategories = Subcategory::orderBy('id', 'asc')->get();
        $types = Type::orderBy('id', 'asc')->get();
        
        return view('admin.product.product_edit')->with([
            'product' => $product,
            'tab' => $tab,
            'categories' => $categories,
            'subcategories' => $subcategories,
            'types' => $types,
        ]);
    }

    public function update(Request $request)
    {
        $tab = $request->tab;
      
        if($request->thumbnail){
            $folder = 'product/';   
           
               $thumbnail = $this->upload_image('IMG', $folder, $request->thumbnail);

        }else{
            $thumbnail = $request->old_thumbnail;
        }

        $slug = $this->getUniqueSlug($request->name, 'product');

        $old = Product::find($request->id);
        $old->category_id = $request->category_id;
        $old->subcategory_id = $request->subcategory_id;
        $old->type_id = $request->type_id;
        $old->gst = $request->gst ? $request->gst : 0;
        $old->name = $request->name;
        $old->thumbnail = $thumbnail;
        $old->description = $request->description;
        $old->show_in_home = $request->show_in_home;
        $old->status = $request->status;
        $old->save();

        Toastr::success('Product Updated');
        return redirect(route('product.edit', [ 'id' => $request->id, 'tab' => $tab ]));
    }

    public function checkTabs($product_id)
    {
        // Feature
        $tab = 'no';
        $features = ProductFeature::where('product_id', $product_id)->where('status', 'Active')->count();
        if($features <= 0){
            $tab = 'feature';
        }
        // Specifications
        $specifications = ProductSpecification::where('product_id', $product_id)->where('status', 'Active')->count();
        if($specifications <= 0){
            $tab = 'specification';
        }
        // Image
        $images = ProductImage::where('product_id', $product_id)->where('status', 'Active')->count();
        if($images <= 0){
            $tab = 'image';
        }
      
        return $tab;
    }
}
