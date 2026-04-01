<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Order;
use App\User;
use App\ProductFeature;
use Illuminate\Support\Facades\Mail;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;


class OrderController extends Controller
{
    public function list()
    {
        $orders = Order::with('order_detail.product', 'user')
                ->orderBy('id', 'desc')
                ->get();
        return view('admin.order.order_list')->with([
            'orders' => $orders
        ]);
    }

    public function details($id, $type)
    {
        $order = Order::where('id', $id)
                ->with('order_details.product')
                ->orderBy('id', 'desc')->first();

        return view('admin.order.order_details')->with([
            'order' => $order,
            'data' => $order,
            'type' => $type
        ]);
    }

    public function update(Request $request, $id)
    {
        Order::where('id', $id)->update([
            'courier' => $request->courier,
            'tracking_number' => $request->tracking_number,
            'delivery_status' => $request->delivery_status,
            'status' => $request->payment_status
        ]);

        $order = Order::with('user')->where('id', $id)->first();
        
        $data['order'] = $order;
        $data['courier'] = $order->courier;
        $data['tracking_number'] = $order->tracking_number;
        $data['delivery_status'] = $order->delivery_status;
        $email = $order->user->email;
        $name = $order->user->name;
        $data['name'] = $name;
        $subject = 'Order '.$order->delivery_status.' - Textile Cart';

        /* send status change email        
            Mail::send('email/order-status', compact('data'), function($q) use ($email, $name, $subject){
                $q->to($email, $name)
                        ->subject($subject);
                $q->from('noreply@textilecart.com','www.textilecart.com');
            });*/
        // send status change email

        return redirect(route('order.detail', ['id' => $id, 'type' => 'edit']))->with([
            'success' => 'Order Updated Successfully'
        ]);
    }

    public function customers()
    {
        $customers = User::where('role', 'Customer')->orderBy('id', 'desc')->get();
        return view('admin.order.customer.customer_list')->with([
            'customers' => $customers
        ]);
    }

    public function customerOrderView($id)
    {
        $customer = User::where('id', $id)->first();
        $orders = Order::with('order_detail')
                ->where('user_id', $id)
                ->orderBy('id', 'desc')
                ->get();

        return view('admin.order.customer.customer_view')->with([
            'customer' => $customer,
            'orders' => $orders
        ]);
    }

    
    public function viewPdf($id)
    {
        // Data
        $data = Order::where('id', $id)
            ->with('order_details.product')
            ->orderBy('id', 'desc')->first();

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/resources/fonts/',
            ]),
            'ind_ta_1' => $fontData + [
                'ind_ta_1' => [
                    'R' => 'ind_ta_1.ttf'
                ]
            ],
            'default_font' => 'ind_ta_1'
        ]);

        // Header
        $header = '<tr class="fourteen bold"><td colspan="12" class="center">INVOICE</td></tr>';

        // Brand Info
        $brandInfo = '<tr>
            <td colspan="4" class="bold">WAFFLE COLLECTION</td>
            <td colspan="4" rowspan="6" class="bold center">BRAND :OSR Jewellery</td>
            <td colspan="1" class="bold">Invoice No.</td>
            <td colspan="1">:</td>
            <td colspan="2">MA'.@$data->id.'/20-21</td>
        </tr>
        <tr>
            <td colspan="4">No:108-131/6 Saraswathi Nagar, Karur. TN . Pin Code - 639 002</td>
            <td colspan="1" class="bold">Date:</td>
            <td colspan="1">:</td>
            <td colspan="2">'.@$data->created_at->format("d-m-Y").'</td>
        </tr>
        <tr>
            <td colspan="4"><b>E.mail:</b> admin@margossahome.com <br><b>GSTIN No:</b>
                33AHOPR4485K1ZN</td>
            <td colspan="1" class="bold">Order No.</td>
            <td colspan="1">:</td>
            <td colspan="2">MHWC'.@$data->id.'2021</td>
        </tr>
        <tr>
            <td colspan="4"><b>Consignee: Mr. / M/s.</b> '.@$data->user->name.'</td>
            <td colspan="1" class="bold">Date of Place</td>
            <td colspan="1">:</td>
            <td colspan="2">'.@$data->created_at->format("d-m-Y").'</td>
        </tr>
        <tr>
            <td colspan="4"> <b>Mobile: </b>'.@$data->user->mobile.' <br> <b>Address:
                </b>'.@$data->address->address.'</td>
            <td colspan="1" class="bold">No. of Product</td>
            <td colspan="1">:</td>
            <td colspan="1" class="right">'.count(@$data->order_details).'</td>
            <td colspan="1">nos.</td>
        </tr>
        <tr>
            <td colspan="4">'.@$data->address->city.' - '.@$data->address->postcode.'</td>
            <td colspan="1" class="bold">No. of Pack</td>
            <td colspan="1">:</td>
            <td colspan="1" class="right">1</td>
            <td colspan="1">nos.</td>
        </tr>';

        // Product Header
        $productHeader = '<tr>
            <td colspan="1" rowspan="2" class="bold center">S.No.</td>
            <td colspan="1" class="bold center">Size</td>
            <td colspan="2" rowspan="2" class="bold center">Description</td>
            <td colspan="2" rowspan="2" class="bold center">SKU No.</td>
            <td colspan="1" rowspan="2" class="bold center">No. of Pcs. / Set</td>
            <td colspan="1" rowspan="2" class="bold center">Qty. Each</td>
            <td colspan="2" rowspan="2" class="bold center">Final Price (Rs.)</td>
            <td colspan="2" class="bold center">Total Amount</td>
        </tr>
        <tr>
            <td colspan="1" class="center">(inch)</td>
            <td colspan="2" class="center">INR. (Rs.)</td>
        </tr>';

        // Products
        $products = '';
        foreach(@$data->order_details as $i => $od){

          
            $set = '';           
            foreach(@$od->product->specifications as $spec){
                if(strtolower($spec->name) == 'set') { $set .= $spec->details; }
            }
            $quantity = @$od->quantity;
            $price = number_format(@$od->price, 2);
            $amount = number_format(@$od->amount, 2);
            $products .= '<tr>
                <td colspan="1" class="center">'.($i+1).'</td>
                <td colspan="1" class="center">16*16</td>
                <td colspan="2">'.@$od->product->name.'</td>
                <td colspan="1" class="center">'.$set.'</td>
                <td colspan="1" class="center">'.$quantity.'</td>
                <td colspan="2" class="right">'.$price.'</td>
                <td colspan="2" class="right">'.$amount.'</td>
            </tr>';
        }
        $products .= '<tr><td colspan="1"></td><td colspan="1"></td><td colspan="2"></td><td colspan="2"></td>
        <td colspan="1"></td><td colspan="1"></td><td colspan="2"></td><td colspan="2"></td></tr><tr>
        <td colspan="1"></td><td colspan="1"></td><td colspan="2"></td><td colspan="2"></td>
        <td colspan="1"></td><td colspan="1"></td><td colspan="2"></td><td colspan="2"></td></tr>';

        // Footer 1
        $footer1 = '<tr>
            <td colspan="6"></td>
            <td colspan="1" class="bold right">No. of Item</td>
            <td colspan="1" class="center">'.@$data->items.'</td>
            <td colspan="2" class="bold center">Sub - Total</td>
            <td colspan="2" class="right">'.number_format((@$data->sub_total), 2).'</td>
        </tr>';

        // Footer 2
        $number = $this->convertNumber(@$data->net_amount);
        $footer2 = '<tr>
            <td colspan="2" class="bold">TOTAL AMT.WRD :</td>
            <td colspan="2">'.$number.'</td>
            <td colspan="1" class="bold">INR</td>
            <td colspan="1" class="bold fourteen">'.number_format(@$data->net_amount, 2).'</td>
            <td colspan="1"></td>
            <td colspan="1" class="bold">CGST</td>
            <td colspan="2" class="center">'.number_format($data->order_details->avg("cgst_percent"),2).'%</td>
            <td colspan="2" class="right">'.number_format($data->order_details->sum("cgst_amount"),2).'</td>
        </tr>
        <tr>
            <td colspan="7">Certified that the particulars given above are true and correct
                the amount indicated
                represents the price actually</td>
            <td colspan="1" class="bold">SGST</td>
            <td colspan="2" class="center">'.number_format($data->order_details->avg("sgst_percent"),2).'%</td>
            <td colspan="2" class="right">'.number_format($data->order_details->sum("sgst_amount"),2).'</td>
        </tr>
        <tr>
            <td colspan="7">charged and that there is no flow additional consideration directly or indirectly from the party.</td>
            <td colspan="1" class="bold">IGST</td>
            <td colspan="2" class="center">'.number_format($data->order_details->avg("igst_percent"),2).'%</td>
            <td colspan="2" class="right">'.number_format($data->order_details->sum("igst_amount"),2).'</td>
        </tr>';

        // Footer 3
        $footer3 = ' <tr>
            <td colspan="8" class="bold">Terms & Conditions:</td>
            <td colspan="2" class="bold">Courier Cost</td>
            <td colspan="2" class="right">'.number_format(@$data->shipping_charge, 2).'
            </td>
        </tr>
        <tr>
            <td colspan="8">1.All Transactions are subject to our Generel conditions of
                sale.</td>
            <td colspan="2" class="bold">Total </td>
            <td colspan="2" class="right">'.number_format((@$data->shipping_charge + @$data->sub_total + @$data->tax), 2).'</td>
        </tr>
        <tr>
            <td colspan="8">2.All Transactions are subject to Karur Jurisdiction.</td>
            <td colspan="2" class="bold">Round Off</td>
            <td colspan="2" class="right">0.00</td>
        </tr>
        <tr>
            <td colspan="8"></td>
            <td colspan="2" class="bold">Grand Total</td>
            <td colspan="2" class="right bold fourteen">'.number_format(@$data->net_amount, 2).'</td>
        </tr>';

        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        $stylesheet = file_get_contents('pdf.css'); // external css
        $mpdf->WriteHTML($stylesheet,1);

        $mpdf->WriteHTML('<div>
                            <table  class="table1">
                                '.$header.$brandInfo.$productHeader.$products.$footer1.$footer2.$footer3.'
                            </table>
                            <html-separator/>
                        </div>');
        $mpdf->Output();
    }

    public function viewSticker($id)
    {
        // Data
        $datas = Order::where('id', $id)
            ->with('order_details.product')
            ->orderBy('id', 'desc')->first();
            
        

        $defaultConfig = (new \Mpdf\Config\ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new \Mpdf\Config\FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $mpdf = new \Mpdf\Mpdf([
            'fontDir' => array_merge($fontDirs, [
                __DIR__ . '/resources/fonts/',
            ]),
            'ind_ta_1' => $fontData + [
                'ind_ta_1' => [
                    'R' => 'ind_ta_1.ttf'
                ]
            ],
            'default_font' => 'ind_ta_1'
        ]);

        $productHeader='';

        foreach (@$datas->order_details as $is => $data) {
                
            $dimention = ProductFeature::where('product_id', $data->product->id)->where('status', 'Active')->where('feature', 'like', '%' . 'DIMENSION' . '%')->first();
            

            $productHeader .= '<table class="sticker mb10"><tr class="">
                <td class="bold ">Product </td>
                <td class="">:</td>
                <td class="">'.$data->product->name.'</td>
                </tr>
               
                <tr class="">
                <td class="bold">Qty. </td>
                <td class="">:</td>
                <td class="">'.$data->quantity.'</td>
                </tr>
                <tr class="">
                <td class="bold">MRP Price </td>
                <td class="">:</td>
                <td class="">Rs. '.$data->price.'.00</td>
                </tr>
                <tr class="">
                <td class="bold">Discount Price </td>
                <td class="">:</td>
                <td class="">Rs. '.$data->offer_price.'.00</td>
                </tr></table>';
        }
        
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont = true;

        $stylesheet = file_get_contents('pdf.css'); // external css
        $mpdf->WriteHTML($stylesheet,1);

        $mpdf->WriteHTML('<div class="flexbox">
                            '.$productHeader.'
                            <html-separator/>
                        </div>');
        $mpdf->Output();
    }

    
    public function convertNumber($num = false)
    {
        $num = str_replace(array(',', ''), '' , trim($num));
        if(! $num) {
        return false;
        }
        $num = (int) $num;
        $words = array();
        $list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight',
        'nine', 'ten', 'eleven',
        'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen',
        'nineteen'
        );
        $list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy',
        'eighty', 'ninety', 'hundred');
        $list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion',
        'quintillion', 'sextillion', 'septillion',
        'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion',
        'quattuordecillion',
        'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion',
        'vigintillion'
        );
        $num_length = strlen($num);
        $levels = (int) (($num_length + 2) / 3);
        $max_length = $levels * 3;
        $num = substr('00' . $num, -$max_length);
        $num_levels = str_split($num, 3);
        for ($i = 0; $i < count($num_levels); $i++) { $levels--; $hundreds=(int)
            ($num_levels[$i] / 100); $hundreds=($hundreds ? ' ' . $list1[$hundreds] . ' hundred'
            . ( $hundreds==1 ? '' : '' ) . ' ' : '' ); $tens=(int) ($num_levels[$i] % 100);
            $singles='' ; if ( $tens < 20 ) { $tens=($tens ? ' and ' . $list1[$tens] . ' ' : ''
            ); } elseif ($tens>= 20) {
            $tens = (int)($tens / 10);
            $tens = ' and ' . $list2[$tens] . ' ';
            $singles = (int) ($num_levels[$i] % 10);
            $singles = ' ' . $list1[$singles] . ' ';
            }
            $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] )
            ) ? ' ' . $list3[$levels] . ' ' : '' );
        } //end for loop
        $commas = count($words);
        if ($commas > 1) {
        $commas = $commas - 1;
        }
        $words = implode(' ', $words);
        $words = preg_replace('/^\s\b(and)/', '', $words );
        $words = trim($words);
        $words = ucfirst($words);
        $words = $words . " only.";
        return $words;
    }
}