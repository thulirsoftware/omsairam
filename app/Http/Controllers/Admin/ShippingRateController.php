<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ShippingRate;
use App\ShippingZone;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class ShippingRateController extends Controller
{
    public function list()
    {
        $rates = ShippingRate::with('zone')->orderBy('id', 'desc')->get();
        $zones = ShippingZone::get();

        return view('admin.shipping.rate.rate_list')->with([
            'rates' => $rates,
            'zones' => $zones
        ]);
    }

    public function save(Request $request)
    {
        $new = new ShippingRate();
        $new->shipping_zone_id = $request->shipping_zone_id;
        $new->minimum_weight = $request->minimum_weight;
        $new->maximum_weight = $request->maximum_weight;
        $new->rate_type = $request->rate_type;
        $new->fixed_rate = $request->fixed_rate;
        $new->slab_rate = $request->slab_rate;
        $new->slab = $request->slab;
        $new->status = $request->status;
        $new->save();

        Toastr::success('Shipping Rate Added');
        return redirect(route('shipping.rate.list'));
    }

    public function edit($id)
    {
        $rate = ShippingRate::where('id', $id)->first();
        $zones = ShippingZone::get();

        return view('admin.shipping.rate.rate_edit')->with([
            'rate' => $rate,
            'zones' => $zones
        ]);
    }

    public function update(Request $request)
    {
        ShippingRate::where('id', $request->id)->update([            
            'shipping_zone_id'      => $request->shipping_zone_id,
            'minimum_weight'    => $request->minimum_weight,
            'maximum_weight'    => $request->maximum_weight,
            'rate_type'    => $request->rate_type,
            'fixed_rate'    => $request->fixed_rate,
            'slab_rate'    => $request->slab_rate,
            'slab'    => $request->slab,
            'status'     => $request->status
        ]);

        Toastr::success('Shipping Rate Updated');
        return redirect(route('shipping.rate.list'));
    }
}
