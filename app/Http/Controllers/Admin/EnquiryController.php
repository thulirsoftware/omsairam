<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Brian2694\Toastr\Facades\Toastr;
use App\Enquiries;

class EnquiryController extends Controller
{
    public function list()
    {
        $enquiries = Enquiries::orderBy('id', 'desc')->get();

        return view('admin.enquiries.list', compact('enquiries'));
    }

    public function edit($id)
    {
        $enquiries = Enquiries::where('id', $id)->first();

        return view('admin.enquiries.edit', compact('enquiries'));
    }

    public function update(Request $request)
    {
        $enquiries = Enquiries::where('id', $request->id)->first();

        $enquiries->notes = $request->notes;
        $enquiries->save();
        
        Toastr::success('Enquiry Updated Successfully');
        return redirect(route('enquiry.list'));
    }
}
