<!DOCTYPE html>
<html>

<head>
    <title>Hi</title>
</head>

<body>
    <table class="table">
        <!-- Invoice Header -->
        <tr class="fourteen bold">
            <td colspan="12" class="center">INVOICE</td>
        </tr>

        <!-- Brand Info -->
        <tr>
            <td colspan="4" class="bold">WAFFLE COLLECTION</td>
            <td colspan="4" rowspan="6" class="bold center">BRAND : MARGOSSA Home</td>
            <td colspan="1" class="bold">Invoice No.</td>
            <td colspan="1">:</td>
            <td colspan="2">MA{{@$data->id}}/20-21</td>
        </tr>
        <tr>
            <td colspan="4">No:108-131/6 Saraswathi Nagar, Karur. TN . Pin Code - 639 002</td>
            <td colspan="1" class="bold">Date:</td>
            <td colspan="1">:</td>
            <td colspan="2">{{ date('d-m-Y', strtotime(@$data->created_at)) }}</td>
        </tr>
        <tr>
            <td colspan="4"><b>E.mail:</b> info@wafflecollection.in <br><b>GSTIN No:</b> 33AHOPR4485K1ZN</td>
            <td colspan="1" class="bold">Order No.</td>
            <td colspan="1">:</td>
            <td colspan="2">MHWC{{@$data->id}}2021</td>
        </tr>
        <tr>
            <td colspan="4"><b>Consignee: Mr. / M/s.</b> {{ @$data->user->name }}</td>
            <td colspan="1" class="bold">Date of Place</td>
            <td colspan="1">:</td>
            <td colspan="2">{{ date('d-m-Y', strtotime(@$data->created_at)) }}</td>
        </tr>
        <tr>
            <td colspan="4"> <b>Mobile: </b>{{ @$data->user->mobile }} <br> <b>Address: </b>{{ @$data->address->address}}</td>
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

        <!-- Header -->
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
                @foreach(@$od->product->specifications as $spec)
                    @if(strtolower($spec->name) == 'sku') {{$spec->details}} @endif
                @endforeach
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
                $list1 = array('', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven',
                    'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'
                );
                $list2 = array('', 'ten', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety', 'hundred');
                $list3 = array('', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion',
                    'octillion', 'nonillion', 'decillion', 'undecillion', 'duodecillion', 'tredecillion', 'quattuordecillion',
                    'quindecillion', 'sexdecillion', 'septendecillion', 'octodecillion', 'novemdecillion', 'vigintillion'
                );
                $num_length = strlen($num);
                $levels = (int) (($num_length + 2) / 3);
                $max_length = $levels * 3;
                $num = substr('00' . $num, -$max_length);
                $num_levels = str_split($num, 3);
                for ($i = 0; $i < count($num_levels); $i++) {
                    $levels--;
                    $hundreds = (int) ($num_levels[$i] / 100);
                    $hundreds = ($hundreds ? ' ' . $list1[$hundreds] . ' hundred' . ( $hundreds == 1 ? '' : '' ) . ' ' : '');
                    $tens = (int) ($num_levels[$i] % 100);
                    $singles = '';
                    if ( $tens < 20 ) {
                        $tens = ($tens ? ' and ' . $list1[$tens] . ' ' : '' );
                    } elseif ($tens >= 20) {
                        $tens = (int)($tens / 10);
                        $tens = ' and ' . $list2[$tens] . ' ';
                        $singles = (int) ($num_levels[$i] % 10);
                        $singles = ' ' . $list1[$singles] . ' ';
                    }
                    $words[] = $hundreds . $tens . $singles . ( ( $levels && ( int ) ( $num_levels[$i] ) ) ? ' ' . $list3[$levels] . ' ' : '' );
                } //end for loop
                $commas = count($words);
                if ($commas > 1) {
                    $commas = $commas - 1;
                }
                $words = implode(' ',  $words);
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
            <td colspan="1" class="bold fourteen">{{ number_format(@$data->net_amount, 2) }}</td>
            <td colspan="1"></td>
            <td colspan="1" class="bold">CGST</td>
            <td colspan="2" class="center">{{ number_format($data->order_details->avg('cgst_percent'),2) }}%</td>
            <td colspan="2" class="right">{{ number_format($data->order_details->sum('cgst_amount'),2) }}</td>
        </tr>
        <tr>
            <td colspan="7">Certified that the particulars given above are true and correct the amount indicated
                represents the price actually</td>
            <td colspan="1" class="bold">SGST</td>
            <td colspan="2" class="center">{{ number_format($data->order_details->avg('sgst_percent'),2) }}%</td>
            <td colspan="2" class="right">{{ number_format($data->order_details->sum('sgst_amount'),2) }}</td>
        </tr>
        <tr>
            <td colspan="7">charged and that there is no flow additional consideration directly or indirectly from the
                party.</td>
            <td colspan="1" class="bold">IGST</td>
            <td colspan="2" class="center">{{ number_format($data->order_details->avg('igst_percent'),2) }}%</td>
            <td colspan="2" class="right">{{ number_format($data->order_details->sum('igst_amount'),2) }}</td>
        </tr>

        <!-- Footer 3 -->
        <tr>
            <td colspan="8" class="bold">Terms & Conditions:</td>
            <td colspan="2" class="bold">Courier Cost</td>
            <td colspan="2" class="right">{{ number_format(@$data->shipping_charge, 2) }}</td>
        </tr>
        <tr>
            <td colspan="8">1.All Transactions are subject to our Generel conditions of sale.</td>
            <td colspan="2" class="bold">Total </td>
            <td colspan="2" class="right">{{ number_format((@$data->shipping_charge + @$data->sub_total + @$data->tax), 2) }}</td>
        </tr>
        <tr>
            <td colspan="8">2.All Transactions are subject to Karur Jurisdiction.</td>
            <td colspan="2" class="bold">Round Off</td>
            <td colspan="2" class="right">0.00</td>
        </tr>
        <tr>
            <td colspan="8"></td>
            <td colspan="2" class="bold">Grand Total</td>
            <td colspan="2" class="right bold fourteen">{{ number_format(@$data->net_amount, 2) }}</td>
        </tr>



    </table>
    <style>
        .table {
            /* font-family: Arial, Helvetica, sans-serif; */
            border-collapse: collapse;
            width: 100%;
            font-size: 12px;
        }

        .table td,
        .table th {
            border: 1px solid #ddd;
            padding: 2px;
        }

        .table tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        .table th {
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
</body>

</html>