<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Settings;
use App\MakeOrder;
use App\SavingsTransactions;
use App\SavingsUsers;

class SettingsController extends Controller
{
    
    public function edit()
    {
        $settings = Settings::orderBy('id', 'desc')->limit(1)->first();

        return view('admin.settings.edit', compact('settings'));
    }


    public function update(Request $request)
    {
        if($request->has('category_menu')){
            $folder = 'categorymenu';   
            $image = $this->upload_image('CATE', $folder, $request->category_menu);
        }else{
            $image = null;
        }

        $settings = Settings::orderBy('id', 'desc')->limit(1)->first();

        if($settings){

            $settings->gst_in = $request->gst_in;
            $settings->category_menu = $image;
            $settings->save();
            
            Toastr::success('Settings Updated Successfully');
            return redirect(route('setting.edit'));
        }else{

            $settings = new Settings();
            $settings->gst_in = $request->gst_in;
            $settings->category_menu = $image;
            $settings->save();

            Toastr::success('Settings Updated Successfully');
            return redirect(route('setting.edit'));

        }
    }

    public function MakeToOrder()
    {
        $makeOrder = MakeOrder::orderBy('id', 'desc')->get();

        return view('admin.MakeOrder.makeorder', compact('makeOrder'));
    }


    /**************** savings *****************/

    public function Savingslist()
    {
        $savings = SavingsUsers::orderBy('id', 'desc')->get();

        return view('admin.savings.list', compact('savings'));
    }

    public function Transactionlist($user_id)
    {
        $trsanctions = SavingsTransactions::where('user_id',$user_id)->get();

        return view('admin.savings.transactions', compact('trsanctions','user_id'));
    }


    public function Savingsupdate($trsaction_id, $status)
    {
        $reviews = SavingsTransactions::where('id', $trsaction_id)->update([
            'status' => $status
        ]);

        Toastr::success('Savings Updated Successfully');
         return redirect()->back()->withSuccess('Thanks for subscribing to our mailing list!');
    }

}
