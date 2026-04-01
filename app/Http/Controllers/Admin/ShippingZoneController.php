<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\ShippingZone;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;

class ShippingZoneController extends Controller
{
    
    public function list()
    {
        $zones = ShippingZone::orderBy('id', 'desc')->get();

        return view('admin.shipping.zone.zone_list')->with([
            'zones' => $zones
        ]);
    }

    public function save(Request $request)
    {
        $new = new ShippingZone();
        $new->type = $request->type;
        $new->digits = $request->digits;
        $new->status = $request->status;
        $new->save();

        Toastr::success('Shipping Zone Added');
        return redirect(route('shipping.zone.list'));
    }

    public function edit($id)
    {
        $zone = ShippingZone::where('id', $id)->first();
        return view('admin.shipping.zone.zone_edit')->with([
            'zone' => $zone
        ]);
    }

    public function update(Request $request)
    {
        ShippingZone::where('id', $request->id)->update([            
            'type'      => $request->type,
            'digits'    => $request->digits,
            'status'     => $request->status
        ]);

        Toastr::success('Shipping Zone Updated');
        return redirect(route('shipping.zone.list'));
    }
}
