<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Enquiries;
use App\Rules\ReCaptchaRule;
use App\MakeOrder;
use App\Notifications\OrderProcessed;
use Illuminate\Support\Facades\Redirect;
use App\Order;

class CommonController extends Controller
{
    public function aboutUs()
    {
        return view('customer.front.about-us');
    }

    public function contactUs()
    {
        return view('customer.front.contact-us');
    }

    public function sendContact(Request $request)
    {
       
       // $data['name'] = $request->name;
        //$data['email'] = $request->email;
        //$data['message'] = $request->message;

        $enquiry = new Enquiries();
        $enquiry->name = $request->name;
        $enquiry->email = $request->email;
        $enquiry->notes = $request->notes;
        $enquiry->mobile_number = $request->mobile_number;
        $enquiry->save();
        
        /*Mail::send('email/contact', compact('data'), function($q) use ($data){
                $q->to('umarnaina@gmail.com', 'No Reply')
                        ->subject('New Enquiry/Feedback Received');
                $q->from('margossahometech@gmail.com','Margossa Home');
            });*/

        return redirect(route('contact-us'))->with([
            'success' => 'We have received your inquiry. Stay tuned, we’ll get back to you very soon'
        ]);
    }

    public function privacyPolicy()
    {
        return view('customer.front.privacy-policy');
    }

    public function refundPolicy()
    {
        return view('customer.front.refund-policy');
    }
     public function shippingPolicy()
    {
        return view('customer.front.shipping-policy');
    }

    public function termsConditions()
    {
        return view('customer.front.terms-conditions');
    }

    public function faq()
    {
        return view('customer.front.faq');
    }
    public function knowYourSilver()
    {
        return view('customer.front.know-your-silver');
    }

    public function savingScheme()
    {
        return view('customer.front.osr-saving-scheme');
    }

     public function productInfo()
    {
        return view('customer.front.product-info');
    }
    public function makeToOrder()
    {
        return view('customer.front.make-order');
    }
    public function makeToOrderSave(Request $request)
    {
         $folder ="attachment";
        if($request->hasFile('attachments'))
        {
             $thumbnail = $this->upload_image('IMG', $folder, $request->attachments);
             $request->request->add(['attachment' => $thumbnail]); 

        }


        $order = MakeOrder::create($request->all());   
         $this->sendMakeOrder();  
        return Redirect::back()->with([
                    'success' => 'Order Placed Successfully',
                    'tab' => 'review'
                ]);
    
    }

    public function store(Request $request)
    {
        $order = Order::first();
       $request->user()->notify(new OrderProcessed($order));
        return redirect()->route('customer.make.order')->with('status', 'Order Placed!');
    }

    
}
