<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ProductPrice;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class ProductPriceController extends Controller
{
    public function update(Request $request)
    {   
        if($request->data){
            foreach($request->data as $data){
                if($data['id'] == '0'){
                    $new = new ProductPrice();
                    $new->product_id        = $data['product_id'];
                    $new->price             = $data['price'];
                    $new->weight            = $data['weight'];
                    $new->save();
                }else{
                    $old = ProductPrice::find($data['id']);
                   
                    $old->price             = $data['price'];
                    $old->weight            = $data['weight'];
                    $old->save();
                }
            }
        }
        Toastr::success('Product Price Updated');
        return redirect()->back();
    }

    public function delete($id)
    {
        $product_id = ProductPrice::where('id', $id)->value('product_id');
        ProductPrice::where('id', $id)->delete();
        Toastr::success('Product Price Deleted');
        return redirect(route('product.edit', [ 'id' => $product_id, 'tab' => 'price' ]));
    }
}
