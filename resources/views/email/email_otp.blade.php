<html>

<body style="max-width:670px;margin:50px auto 10px;background-color:#fff;padding:50px;-webkit-border-radius:3px;-moz-border-radius:3px;border-radius:3px;-webkit-box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24);-moz-box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24);box-shadow:0 1px 3px rgba(0,0,0,.12),0 1px 2px rgba(0,0,0,.24); border-top: solid 10px green;font-family: Open Sans, sans-serif;font-size:100%;font-weight:400;line-height:1.4;color:#000;">

  <table>
    <thead>
      <tr>
        <th style="text-align:center;font-size:20px">Om Sairam Jewellery Palace </th>
        
      </tr>
    </thead>
    <tbody>
    
        <td>
          <p style="padding-top:10px;padding-left:20px">Hello {{ ucfirst($user->name) }},</p>
          <p style="padding-left:20px">You have successfully enrolled for {{$plan->plan}}, please make payments every month to derive best benefits.
        </td>
      </tr>
        <tr>
        <td colspan="2" style="padding:5px;">
          <p style="font-size:14px;margin:0;padding:10px;font-weight:bold;">
            <strong style="font-size:12px;">Name: {{ $user->name }} </strong><br>
            <strong style="font-size:12px;">Email: {{ $user->email }} </strong><br>
            <strong style="font-size:12px;">Mobile: {{ $user->mobile }} </strong><br>
            <strong style="font-size:12px;">Address: {{ $user->shipping_address }} </strong>
          </p>
          
        </td>
      </tr>
    <tr>
        <td colspan="2" style="padding:5px;">
          <p style="font-size:14px;margin:0;padding:10px;font-weight:bold;">
              <?php
                $price = App\cfgGoldSilverPrice::orderby('id','desc')->first();
              ?>
              @if($plan->id=="1")
                <strong style="font-size:12px;">Today's Gold Rate:  {{$price->gold_price}} </strong><br>
                @elseif($plan->id=="2")
                 <strong style="font-size:12px;">Today's Silver Rate:  {{$price->silver_price}} </strong><br>
                 @else
                  <strong style="font-size:12px;">Today's Gold Rate: {{$price->gold_price}} </strong><br>
                   <strong style="font-size:12px;">Today's Silver Rate: {{$price->silver_price}} </strong><br>
                @endif
                 <strong style="font-size:12px;">Payment Mode :  {{$trsanctions1->payment_type}} </strong><br>
          </p>
          
        </td>
      </tr>
      <tr>
        <td colspan="2" style="padding:5px;">
          <p style="font-size:14px;margin:0;padding:10px;font-weight:bold;">
              @if($plan->id!="3")
                <strong style="font-size:12px;">Purchased Weight: {{ $trsanctions1->weight }} gms </strong><br>
                @endif
            <strong style="font-size:12px;">Paid Amount: {{ $trsanctions1->amount }} </strong>
          </p>
          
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