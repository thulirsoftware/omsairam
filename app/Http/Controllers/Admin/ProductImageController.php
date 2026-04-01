<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ProductImage;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\cfgGoldSilverPrice;

class ProductImageController extends Controller
{
    public function update(Request $request)
    {
        if($request->data){
            foreach($request->data as $data){
                if($data['id'] == '0'){
                    $uploadedFile = $data['image'];
                     $folder = 'product/image';   
                     $image = $this->upload_image('IMG', $folder, $uploadedFile);

                    $new = new ProductImage();
                    $new->product_id          = $data['product_id'];
                    $new->image               = $thumbnail;
                    $new->display_order       = $data['display_order'];
                    $new->status              = $data['status'];
                    $new->save();
                }else{
                    if(isset($data['image'])){
                       $uploadedFile = $data['image'];
                     $folder = 'product/image';   
                     $thumbnail = $this->upload_image('IMG', $folder, $uploadedFile);
              
                    }else{
                        $thumbnail = $data['old_image'];
                    }
                    $old = ProductImage::find($data['id']);
                    $old->image         = $thumbnail;
                    $old->display_order = $data['display_order'];
                    $old->status        = $data['status'];
                    $old->save();
                }
            }
        }
        Toastr::success('Product Image Updated');
        return redirect(route('product.edit', [ 'id' => $request->id, 'tab' => 'image' ]));
    }

    public function delete($id)
    {
        $product_id = ProductImage::where('id', $id)->value('product_id');
        ProductImage::where('id', $id)->delete();
        Toastr::success('Product Image Deleted');
        return redirect(route('product.edit', [ 'id' => $product_id, 'tab' => 'image' ]));
    }
}
