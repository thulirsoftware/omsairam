@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Orders Received</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="tab-content">

                    <!-- main Service -->
                    <div class="tab-pane active">
                        <table id="example1" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Date</th>
                                    <th>Customer Details</th>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Items</th>
                                    <th>Price</th>
                                    <th>Payment Type</th>
                                    <th>Status</th>
                                    <th>Delivery Status</th>

                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orders as $i => $order)
                                @if($order->order_detail!=null)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $order->created_at->toDateString() }}</td>
                                    <td>
                                        <p><i class="fa fa-user"></i>&nbsp; {{ ucfirst(@$order->user->name) }}</p>
                                        <p> <i class="fa fa-phone"></i>&nbsp; {{ $order->user->mobile }}</p>
                                    </td>
                                    <td>
                                        <img width="50px" src="{{ @$order->order_detail->product->ThumbnailUrl }}"
                                            alt="">
                                    </td>
                                    <td><b>{{$order->order_detail->product->name}}</b></td>
                                    <td>{{ $order->items }}</td>
                                    <td>{{ $order->net_amount }}</td>
                                     <td>
                                        <p>{{ $order->order_detail->payment_type }}
                                        </p>
                                         <p><b>Reference No :</b> {{ $order->order_detail->payment_reference_no }}</p>
                                         <p><b>Mobile No :</b> {{ $order->order_detail->mobile_no }}</p>
                                         @if($order->order_detail->payment_type=="Bank")
                                            <p><b>Bank Name :</b> {{ $order->order_detail->bank_name }}</p>
                                         @endif
                                    </td>
                                    <td>{{ $order->status }}</td>
                                    <td>{{ $order->delivery_status }}</td>
                                    <td>
                                        <a href="{{ route('order.detail', [ 'id' => $order->id , 'type' => 'view' ]) }}">
                                            <span class="badge bg-info">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </a>
                                        <a href="{{ route('order.detail', [ 'id' => $order->id , 'type' => 'edit' ]) }}">
                                            <span class="badge bg-danger">
                                                <i class="fas fa-edit"></i>
                                            </span>
                                        </a>
                                        <a href="{{ route('order.sticker.pdf', [ 'id' => $order->id ]) }}">
                                            <span class="badge bg-danger">
                                                <i class="fas fa-list-alt"></i>
                                            </span>
                                        </a>
                                    </td>
                                </tr>
                                @endif
                                @endforeach
                            </tbody>
                        </table>
                    </div>


                </div>
            </div>
        </div>
    </div>

</div>

@endsection