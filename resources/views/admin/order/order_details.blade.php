@extends('layouts.app')
@section('content')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/2.1.1/jquery.min.js"></script>
<script src="http://kendo.cdn.telerik.com/2017.2.621/js/kendo.all.min.js"></script>

<div class="content-wrapper">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    @if($type == 'edit')
                    <h1>Edit Order</h1>
                    @else
                    <h1>View Order</h1>
                    @endif
                </div>
            </div>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <div class="row">
                <div class="@if($type == 'edit') col-md-8 @else col-md-12 @endif">
                    <div class="card card-primary">
                        <div class="card-body">

                            <a href="{{ route('order.invoice.pdf', [ 'id' => $data->id ]) }}" target="_blank" class="btn btn-sm btn-primary" style="color:#fff;"> Download
                                Invoice</a>
                            <!-- <a onclick="ExportPdf()" class="btn btn-sm btn-primary" style="color:#fff;"> Download
                                Invoice</a> -->
                                <br><br>
                            <table class="table1">
                                <!-- Invoice Header -->
                                <tr class="fourteen bold">
                                    <td colspan="12" class="center">INVOICE</td>
                                </tr>

                                <!-- Brand Info -->
                                <tr>
                                    <td colspan="4" class="bold">WAFFLE COLLECTION</td>
                                    <td colspan="4" rowspan="6" class="bold center">BRAND : OSR Jewellery</td>
                                    <td colspan="1" class="bold">Invoice No.</td>
                                    <td colspan="1">:</td>
                                    <td colspan="2">MA{{@$data->id}}/20-21</td>
                                </tr>
                                <tr>
                                    <td colspan="4">Om Sairam Jewellery Palace, Old No. 3/8, New No. 19/8, Mothilal Street, (Near Ranganathan Street, Dhandapani Street), T.Nagar, Chennai – 600017</td>
                                    <td colspan="1" class="bold">Date:</td>
                                    <td colspan="1">:</td>
                                    <td colspan="2">{{ @$data->created_at->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"><b>E.mail:</b> omsairamsilvershop33@gmail.com <br><b>GSTIN No:</b>
                                        </td>
                                    <td colspan="1" class="bold">Order No.</td>
                                    <td colspan="1">:</td>
                                    <td colspan="2">OSR{{@$data->id}}2021</td>
                                </tr>
                                <tr>
                                    <td colspan="4"><b>Consignee: Mr. / M/s.</b> {{ @$data->user->name }}</td>
                                    <td colspan="1" class="bold">Date of Place</td>
                                    <td colspan="1">:</td>
                                    <td colspan="2">{{ @$data->created_at->format('d-m-Y') }}</td>
                                </tr>
                                <tr>
                                    <td colspan="4"> <b>Mobile: </b>{{ @$data->user->mobile }} <br> <b>Address:
                                        </b>{{ @$data->address->address}}</td>
                                    <td colspan="1" class="bold">No. of Product</td>
                                    <td colspan="1">:</td>
                                    <td colspan="1" class="right">{{ count(@$data->order_details) }}</td>
                                    <td colspan="1">nos.</td>
                                </tr>
                                <tr>
                                    <td colspan="4">{{ @$data->address->city}} - {{ @$data->address->postcode }}</td>
                                    <td colspan="1" class="bold">No. of Pack</td>
                                    <td colspan="1">:</td>
                                    <td colspan="1" class="right">1</td>
                                    <td colspan="1">nos.</td>
                                </tr>

                                <!-- Product Header -->
                                <tr>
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
                                </tr>

                                <!-- Products -->
                                @foreach(@$data->order_details as $i => $od)
                                <tr>
                                    <td colspan="1" class="center">{{ $i+1 }}</td>
                                    <td colspan="1" class="center">16*16</td>
                                    <td colspan="2">{{ $od->product->name }}</td>
                                    <td colspan="2" class="center">
                                    
                                    </td>
                                    <td colspan="1" class="center">1</td>
                                    <td colspan="1" class="center">{{ @$od->quantity }}</td>
                                    <td colspan="2" class="right">{{ number_format(@$od->price, 2) }}</td>
                                    <td colspan="2" class="right">{{ number_format(@$od->amount, 2) }}</td>
                                </tr>
                                @endforeach

                                <tr>
                                    <td colspan="1"></td>
                                    <td colspan="1"></td>
                                    <td colspan="2"></td>
                                    <td colspan="2"></td>
                                    <td colspan="1"></td>
                                    <td colspan="1"></td>
                                    <td colspan="2"></td>
                                    <td colspan="2"></td>
                                </tr>

                                <!-- Footer -->
                                <tr>
                                    <td colspan="6"></td>
                                    <td colspan="1" class="bold right">No. of Item</td>
                                    <td colspan="1" class="center">1</td>
                                    <td colspan="2" class="bold center">Sub - Total</td>
                                    <td colspan="2" class="right">{{ number_format((@$data->sub_total), 2) }}</td>
                                </tr>

                                <!-- Footer 2 -->
                                @php
                                function convertNumber($num = false)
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
                                    @endphp
                                    <tr>
                                        <td colspan="2" class="bold">TOTAL AMT.WRD :</td>
                                        <td colspan="2">{{ convertNumber(@$data->net_amount) }}</td>
                                        <td colspan="1" class="bold">INR</td>
                                        <td colspan="1" class="bold fourteen">{{ number_format(@$data->net_amount, 2) }}
                                        </td>
                                        <td colspan="1"></td>
                                        <td colspan="1" class="bold">CGST</td>
                                        <td colspan="2" class="center">
                                            {{ number_format($data->order_details->avg('cgst_percent'),2) }}%</td>
                                        <td colspan="2" class="right">
                                            {{ number_format($data->order_details->sum('cgst_amount'),2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="7">Certified that the particulars given above are true and correct
                                            the amount indicated
                                            represents the price actually</td>
                                        <td colspan="1" class="bold">SGST</td>
                                        <td colspan="2" class="center">
                                            {{ number_format($data->order_details->avg('sgst_percent'),2) }}%</td>
                                        <td colspan="2" class="right">
                                            {{ number_format($data->order_details->sum('sgst_amount'),2) }}</td>
                                    </tr>
                                    <tr>
                                        <td colspan="7">charged and that there is no flow additional consideration
                                            directly or indirectly from the
                                            party.</td>
                                        <td colspan="1" class="bold">IGST</td>
                                        <td colspan="2" class="center">
                                            {{ number_format($data->order_details->avg('igst_percent'),2) }}%</td>
                                        <td colspan="2" class="right">
                                            {{ number_format($data->order_details->sum('igst_amount'),2) }}</td>
                                    </tr>

                                    <!-- Footer 3 -->
                                    <tr>
                                        <td colspan="8" class="bold">Terms & Conditions:</td>
                                        <td colspan="2" class="bold">Courier Cost</td>
                                        <td colspan="2" class="right">{{ number_format(@$data->shipping_charge, 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">1.All Transactions are subject to our Generel conditions of
                                            sale.</td>
                                        <td colspan="2" class="bold">Total </td>
                                        <td colspan="2" class="right">
                                            {{ number_format((@$data->shipping_charge + @$data->sub_total + @$data->tax), 2) }}
                                        </td>
                                    </tr>
                                    <tr>
                                        <td colspan="8">2.All Transactions are subject to Karur Jurisdiction.</td>
                                        <td colspan="2" class="bold">Round Off</td>
                                        <td colspan="2" class="right">0.00</td>
                                    </tr>
                                    <tr>
                                        <td colspan="8"></td>
                                        <td colspan="2" class="bold">Grand Total</td>
                                        <td colspan="2" class="right bold fourteen">
                                            {{ number_format(@$data->net_amount, 2) }}</td>
                                    </tr>



                            </table>
                            <style>
                            .table1 {
                                /* font-family: Arial, Helvetica, sans-serif; */
                                border-collapse: collapse;
                                width: 100%;
                                font-size: 12px;
                            }

                            .table1 td,
                            .table1 th {
                                border: 1px solid #ddd;
                                padding: 2px;
                            }

                            .table1 tr:nth-child(even) {
                                background-color: #f2f2f2;
                            }

                            .table1 th {
                                background-color: #04AA6D;
                            }

                            tr.fourteen {
                                font-weight: bold;
                                font-size: 14px;
                            }

                            td.fourteen {
                                font-weight: bold;
                                font-size: 14px;
                            }

                            td.center {
                                text-align: center;
                            }

                            td.right {
                                text-align: right;
                            }

                            td.bold {
                                font-weight: bold;
                            }
                            </style>
                        </div>
                    </div>
                </div>
                @if($type == 'edit')
                <div class="col-md-4">
                    <div class="card card-primary">
                        <div class="card-header">
                            <h3 class="card-title">Delivery Update</h3>
                        </div>
                        <div class="card-body">
                            <form action="{{ route('order.update', [ 'id' => $order->id ]) }}" method="post">
                                <table id="" class="table">
                                    <tbody>
                                        <tr>
                                            <th>Courier:</th>
                                            <td>
                                                <input type="text" name="courier" value="{{ $order->courier }}"
                                                    class="form-control">
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>Tracking Number:</th>
                                            <td>
                                                <input type="text" name="tracking_number"
                                                    value="{{ $order->tracking_number }}" class="form-control">
                                            </td>
                                        </tr>
                                        @if($order->status!="Paid")
                                        <tr>
                                            <th>Payment Status:</th>
                                            <td>
                                                <select name="payment_status" class="form-control">
                                                    <option @if($order->status == 'Created') selected
                                                        @endif value="Created">Created</option>
                                                    <option @if($order->status == 'Cancelled') selected @endif
                                                        value="Cancelled">Cancelled</option>
                                                    <option @if($order->status == 'Pending') selected @endif
                                                        value="Pending">Pending</option>
                                                    <option @if($order->status == 'Paid') selected @endif
                                                        value="Paid">Paid</option>
                                                </select>
                                            </td>
                                        </tr>
                                        @else
                                        <tr>
                                            <th>Payment Status:</th>
                                            <td>
                                                <select class="form-control" disabled="">
                                                    <option @if($order->status == 'Created') selected
                                                        @endif value="Created">Created</option>
                                                    <option @if($order->status == 'Cancelled') selected @endif
                                                        value="Cancelled">Cancelled</option>
                                                    <option @if($order->status == 'Pending') selected @endif
                                                        value="Pending">Pending</option>
                                                    <option @if($order->status == 'Paid') selected @endif
                                                        value="Paid">Paid</option>
                                                </select>
                                            </td>
                                            <input type="hidden" name="payment_status" value="{{$order->status}}">
                                        </tr>
                                        @endif
                                        <tr>
                                            <th>Status:</th>
                                            <td>
                                                <select name="delivery_status" class="form-control">
                                                    <option @if($order->delivery_status == 'Order Received') selected
                                                        @endif value="Order Received">Order Received</option>
                                                    <option @if($order->delivery_status == 'Processed') selected @endif
                                                        value="Processed">Processed</option>
                                                    <option @if($order->delivery_status == 'Shipped') selected @endif
                                                        value="Shipped">Shipped</option>
                                                    <option @if($order->delivery_status == 'Delivered') selected @endif
                                                        value="Delivered">Delivered</option>
                                                </select>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td>
                                                <button class="btn btn-primary">Update</button>
                                            </td>
                                            <th></th>
                                        </tr>
                                    </tbody>
                                </table>
                            </form>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </section>
</div>

<style>
.alert {
    position: relative;
    padding: .75rem 1.25rem;
    margin-bottom: 1rem;
    border: 1px solid transparent;
    border-radius: .25rem;
}

.alert-success {
    color: #155724;
    background-color: #d4edda;
    border-color: #c3e6cb;
}
</style>

<script>
function ExportPdf() {
    kendo.drawing
        .drawDOM("#bill-canvas", {
            forcePageBreak: ".page-break",
            paperSize: "A4",
            margin: {
                top: "1cm",
                bottom: "1cm"
            },
            scale: 0.8,
            height: 500,
            template: $("#page-template").html(),
            keepTogether: ".prevent-split"
        })
        .then(function(group) {
            kendo.drawing.pdf.saveAs(group, "Invoice_{{$order->id}}_{{$order->created_at->toDateString()}}.pdf")
        });
}
</script>
@endsection