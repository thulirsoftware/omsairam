<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PDF;
use App\Order;

class PDFController extends Controller
{
    public function generatePDF()
    {
        $data = Order::where('id', '8')
                ->with('order_details.product', 'order_details.product.specifications')
                ->orderBy('id', 'desc')->first();
                
         return view('myPDF')->with([
             'data' => $data
         ]);       
                
                
        $pdf = PDF::loadView('myPDF', $data);
        return $pdf->download('itsolutionstuff.pdf');
    }
}
