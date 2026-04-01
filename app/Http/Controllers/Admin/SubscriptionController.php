<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Subscriptions;

class SubscriptionController extends Controller
{
    public function list()
    {
        $subscriptions = Subscriptions::orderBy('id', 'desc')->get();

        return view('admin.subscriptions.list', compact('subscriptions'));
    }

    public function save( Request $request)
    {
        $subscriptions = new Subscriptions();
        $subscriptions->mobile_no = $request->mobile_no;
        $subscriptions->save();

        Toastr::success('Subscription Added');
        return redirect()->back()->withSuccess('Thanks for subscribing to our mailing list!');
    }

}
