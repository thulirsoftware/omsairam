@extends('layouts.app-front-demo2')
@section('content')
<style>
.btn-success {
    color: #fff;
    background-color: #198754;
    border-color: #198754;
    width: 120px;
    margin-left: 350px;
    margin-bottom: 30px;
}
.razorpay-payment-button{
    display: inline-block;
font-weight: 400;
text-align: center;
white-space: nowrap;
vertical-align: middle;
-webkit-user-select: none;
-moz-user-select: none;
-ms-user-select: none;
user-select: none;
border: 1px solid transparent;
    border-top-color: transparent;
    border-right-color: transparent;
    border-bottom-color: transparent;
    border-left-color: transparent;
padding: .375rem .75rem;
font-size: 1rem;
line-height: 1.5;
border-radius: .25rem;
transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
color: #fff;
background-color: #28a745;
border-color: #28a745;
}
.card {
    border: none;
    background-color: #e9ecef;
    border-radius: 4px
    width: 60%;
}
.btn-primary {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
    width: 220px;
}
.btn-primary:hover {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
    width: 220px;
}
.btn-primary:focus {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
    width: 220px;
}
table {
    border-collapse: separate;
    border-spacing: 0 1em;
}

th {
  text-align: left;
}
</style>
<br><br>

   
<div class="container">
         @if(Session::has('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
         @endif
        <div class="row founder-persons mb-5">
             <div class="col-md-3 pt-5">
                 @include('customer.back.common.sidebar')
            </div>
            <div class="col-md-7 pt-5">
                <h5>OSR Saving Scheme</h5>
                 <form action="{{ route('savings.pay.Razorpay') }}" method="POST" >

                                    @csrf
                  
                        <div class="be-sakar">
                    <table class="table">
                         <tr>
                           
                            <th>Customer Id:</th>
                           
                            <td>{{$trsanctions->customer_id}}</td>
                                       
                        </tr>
                        <tr>
                            <th>Plan Name:</th>
                            <?php $plan = App\SavingsCfg::where('id',$trsanctions->plan_id)->first(); ?>
                            <td>{{$plan->plan}}</td>
                                       
                        </tr>
                        <tr>
                            <th>Weight:</th>
                            <td>{{$trsanctions->weight}}</td>
                                       
                        </tr>
                        <tr>
                            <th>Amount:</th>
                            <td>₹ {{$trsanctions->amount}}</td>
                                       
                        </tr>
                          
                         <tr>
                            <th>Razorpay Fee :</th>
                            <td>₹ {{$trsanctions->transaction_amount}}</td>
                                       
                        </tr>
                         <tr>
                            <th>Total:</th>
                            <?php
                                $total = $trsanctions->amount +  $trsanctions->transaction_amount;
                            ?>
                            <td>₹ {{$total}}</td>
                                       
                        </tr>
                     
                    </table>
                     </div> <br>
                      <script src="https://checkout.razorpay.com/v1/checkout.js"

                                <?php $net_amount = $total *100;?>
                              data-key="rzp_live_aOxDo36WRpj3Nl"

                                            data-amount="{{ $net_amount}}"

                                            data-buttontext="Make Payment"
                                             data-button.color="#ff7529"

                                            data-name="OSR"

                                            data-description="OSR Payment"

                                            data-image="https://omsairamsilvershop.com/wp-content/uploads/2020/02/logo-small.jpeg"

                                            data-prefill.name="name"

                                            data-prefill.email="email"

                                            data-theme.color="#ff7529">

                                    </script>
                     </form>  
                   
            </div>
           
                    
                 
                  
            </div>
            
        </form>
               
    </div>
</div>

@endsection