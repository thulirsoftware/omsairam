<html>

<body style="background-color:#e2e1e0;font-family: Open Sans, sans-serif;font-size:100%;font-weight:400;line-height:1.4;color:#000;">
  <table style="max-width:670px;margin:50px auto 10px;background-color:#fff;padding:50px;-webkit-border-radius:3px;-moz-border-radius:3px;border-radius:3px;-webkit-box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24);-moz-box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24);box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24); border-top: solid 10px green;">
    <thead>
      <tr>
        <th style="text-align:left;">Om Sairam Jewellery Palace</th>
        <th style="text-align:right;font-weight:400;">{{ $order->created_at->toDateString() }}</th>
      </tr>
    </thead>
    <tbody>
      <tr>
        <td style="height:35px;"></td>
      </tr>
      <tr>
        <td colspan="2" style="border: solid 1px #ddd; padding:10px 20px;">
          <p style="font-size:14px;margin:0 0 6px 0;"><span style="font-weight:bold;display:inline-block;min-width:150px">Order status</span><b style="color:green;font-weight:normal;margin:0">{{ $order->status }}</b></p>
         
          <p style="font-size:14px;margin:0 0 0 0;"><span style="font-weight:bold;display:inline-block;min-width:146px">Order amount</span> Rs. {{ number_format($order->net_amount,2) }}</p>

           <p style="font-size:14px;margin:0 0 0 0;"><span style="font-weight:bold;display:inline-block;min-width:146px">Delivery Status</span>{{ $order->delivery_status }}</p>
        </td>
      </tr>
      <tr>
        <td style="height:35px;"></td>
      </tr>
      <tr>
        <td style="width:50%;padding:20px;vertical-align:top">
          <p style="margin:0 0 10px 0;padding:0;font-size:14px;"><span style="display:block;font-weight:bold;font-size:13px">Name</span>  {{ ucfirst($order->user->name) }}</p>
          <p style="margin:0 0 10px 0;padding:0;font-size:14px;"><span style="display:block;font-weight:bold;font-size:13px;">Email</span>  {{ $order->user->email }}</p>
          <p style="margin:0 0 10px 0;padding:0;font-size:14px;"><span style="display:block;font-weight:bold;font-size:13px;">Phone</span> {{ $order->user->mobile }}</p>
        </td>
        <td style="width:50%;padding:20px;vertical-align:top">
          <p style="margin:0 0 10px 0;padding:0;font-size:14px;"><span style="display:block;font-weight:bold;font-size:13px;">Address</span>  {{ $order->address->address }} - {{ $order->address->city }}, {{ $order->address->country }} - {{ $order->address->postcode }}</p>
         
        </td>
      </tr>
      <tr>
        <td colspan="2" style="font-size:20px;padding:30px 15px 0 15px;">Items</td>
      </tr>
      <tr>
        <td colspan="2" style="padding:15px;">
          @foreach ($order->order_details as $i => $order_detail)

          <p style="font-size:14px;margin:0;padding:10px;border:solid 1px #ddd;font-weight:bold;">
               
               
            <span style="display:block;font-size:13px;font-weight:normal;">{{$order_detail->product->name}}</span> Rs. {{ number_format($order_detail->amount,2) }} <b style="font-size:12px;font-weight:300;"> {{ number_format($order_detail->price,2) }} x {{ $order_detail->quantity }}</b> 
            Weight: @if($order_detail->productPrices->weight!=null){{$order_detail->productPrices->weight }} @else
            NA
            @endif
            <span style="display:block;font-size:13px;font-weight:normal;">Payment Mode : {{$order_detail->payment_type}}</span>
            </b>
          </p>
           @endforeach
          
        </td>
      </tr>
    </tbody>
    <tfooter>
      <tr>
        <td colspan="2" style="font-size:14px;padding:50px 15px 0 15px;">
          <strong style="display:block;margin:0 0 10px 0;">Regards</strong> Om Sairam Jewellery Palace<br><br>
          <b>Phone:</b> +91 82208 32758 (India)<br>
          <b>Email:</b> omsairamsilvershop33@gmail.com
        </td>
      </tr>
    </tfooter>
  </table>
</body>

</html>