<div style="width=100%; padding:20px">
    <div style="text-align: center;">
        <img src="{{ url('images/invoice-logo.png') }}" width="200px" height="80px">
    </div>
    <div
        style="width=100%; background-color:#d9d9d9; padding:20px; text-align: center; font-size: 20px; font-weight: bold;">
        <img src="{{ url('images/green-tick.png') }}" width="50px" height="50px">
        <p>Your order has been {{ $data['delivery_status'] }} Successfully.</p><br>
    </div>
    <p style="font-size: 14px;">Hi {{ $data['name'] }},</p>

    @if($data['delivery_status'] == 'Processed')
    <p style="font-size: 14px;">Thanks for shopping with Om Sairam Jewellery Palace  <br>
        We are pleased to inform you that your order has been confirmed. <br>
        We will dispatch your order and send out the communication soon. </p>
    @elseif($data['delivery_status'] == 'Delivered')
    <p style="font-size: 14px;">Your order has been delivered. </p>
    @else
    <p style="font-size: 14px;">Your order has been dispatched from our warehouse. Your order is on the way.</p>
    @endif

    @if($data['delivery_status'] != 'Delivered')
    <div style="text-align: center;">
        <br>
        <a href="#" style="padding: 10px 30px;
        background-color: #040473;
        color: #fff;
        text-decoration: none;
        border-radius: 10px;">TRACK PACKAGE</a>
        <br><br>
    </div>
    @endif

    <p>Your Order Summary is provided below:</p>

    @php
    $order = $data['order'];
    @endphp
    <table style="border: 1px solid #d9d9d9;width: 100%; border-collapse: collapse;">
        <thead>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;">Sl No</th>
                <th style="padding: 10px;" colspan="3">Product</th>
                <th style="padding: 10px;">Details</th>
                <th style="padding: 10px;">Price x Qty</th>
                <th style="padding: 10px;">Amount</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($order->order_details as $i => $order_detail)
            <tr style="border: 1px solid #d9d9d9;">
                <td style="padding: 10px;">{{ $i+1 }}</td>
                <td style="padding: 10px;" colspan="3"><span>{{$order_detail->product->name}}</span></td>
                <td style="padding: 10px;">
                @if($order_detail->digital)
                    <small>Digital : {{ $order_detail->digital }}</small> <br>
                @endif
                @if($order_detail->combo)
                    <small>Combo : {{ $order_detail->combo }}</small> <br>
                @endif
                    <small>Weight : ({{ $order_detail->weight }}x{{ $order_detail->quantity }})
                        {{ $order_detail->total_weight }} grams</small>
                </td>
                <td style="padding: 10px;">{{ number_format($order_detail->price,2) }} x {{ $order_detail->quantity }}</td>
                <td style="text-align: right; padding:10px; ">{{ number_format($order_detail->amount,2) }}</td>
            </tr>
            @endforeach
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Payment Status</th>
                <td style="padding: 10px;" colspan="2">{{ $order->status }}</td>
                <td style="padding: 10px;"></td>
                <td style="padding: 10px;"><b>Sub Total:</b></td>
                <td style="text-align: right; padding:10px;">{{ number_format($order->sub_total,2) }}</td>
            </tr>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Order Date</th>
                <td style="padding: 10px;" colspan="2">{{ $order->created_at->toDateString() }}</td>
                <td style="padding: 10px;"></td>
                <td style="padding: 10px;"><b>Shipping:</b></td>
                <td style="text-align: right; padding:10px;">{{ number_format($order->shipping_charge,2) }}</td>
            </tr>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Delivery Status</th>
                <td style="padding: 10px;" colspan="2">{{ $order->delivery_status }}</td>
                <td style="padding: 10px;"></td>
                <td style="padding: 10px;"><b>Total:</b></td>
                <td style="text-align: right; padding:10px;">{{ number_format($order->net_amount,2) }}</td>
            </tr>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Customer Details</th>
                <td style="padding: 10px;" colspan="2">
                    <span>
                        {{ ucfirst($order->user->name) }}
                    </span><br>
                    <span>
                        {{ $order->user->email }}
                    </span><br>
                    <span>
                        {{ $order->user->mobile }}
                    </span>
                </td>
                <td style="padding: 10px;" colspan="3"></td>
            </tr>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Customer Address</th>
                <td style="padding: 10px;" colspan="2">
                    <span>
                        {{ $order->address->address }}
                    </span><br>
                    <span> {{ $order->address->city }}, {{ $order->address->country }} -
                        {{ $order->address->postcode }}</span>
                </td>
                <td style="padding: 10px;" colspan="3"></td>
            </tr>
            <tr style="border: 1px solid #d9d9d9;">
                <th style="padding: 10px;" colspan="2">Courier Status</th>
                <td style="padding: 10px;" colspan="2">
                    {{ $order->courier }} <br>
                    #{{ $order->tracking_number }} <br>
                </td>
                <td style="padding: 10px;" colspan="3"></td>
            </tr>
        </tbody>
    </table>

    <br>
  
    <p>Regards,<br>
        Om Sairam Jewellery Palace. </p>
    <p>NEED HELP ? </p>
    <p>For queries, or any assistance <a href="{{ url('contact-us') }}" target="_blank">contact us</a></p>

</div>