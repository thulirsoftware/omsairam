@extends('layouts.app-front-demo2')
@section('content')
<style>

#sidebar ul li.active {
    border-left: 5px solid #ff5252;
    color: white;
}
 #sidebar {
    padding: 15px 0px 15px 0px;
    border-radius: 10px
}#sidebar .h4 {
    font-weight: 500;
    padding-left: 15px
}

#sidebar ul {
    list-style: none;
    margin: 0;
    padding-left: 0rem
}

#sidebar ul li {
    padding: 10px 0;
    display: block;
    padding-left: 1rem;
    padding-right: 1rem;
    border-left: 5px solid transparent;
    color: black;
}

#sidebar ul li.active {
    border-left: 5px solid #ff5252;
    color: white;
}

#sidebar ul li a {
    display: block;
    color: black;
}

#sidebar ul li a .fas,
#sidebar ul li a .far {
    color: #ddd
}

#sidebar ul li a .link {
    color: #fff;
    font-weight: 500;
    color: black;
}
#sidebar ul li a .link .active {
    color: #fff;
    font-weight: 500;
    color: white;
}

#sidebar ul li a .link-desc {
    font-size: 0.8rem;
    color: black;
}
.btn-success {
    color: #fff;
    background-color: #198754;
    border-color: #198754;
    width: 120px;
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
.close
{
    background-color: #fff;
    border: none;
    font-size: 35px;
}
</style>
<br><br>

   

    <div class="container">
          <form action="" method="POST" id="payment_form">
        <div class="row founder-persons mb-5">
            <div class="col-md-3 pt-5">
                 @include('customer.back.common.sidebar')
            </div>
            <div class="col-md-6 pt-5">
                <h5>OSR Saving Scheme</h5>
                  
                        <div class="be-sakar">
                    <table class="table">
                         <tr>
                            <th>Customer Id:</th>
                           
                            <td>{{$trsanctions->customer_id}}</td>
                                       
                        </tr>
                        <tr>
                            <th>Plan Name:</th>
                            <?php $plan = App\SavingsCfg::where('id',$trsanctions->plan_id)->first();
                                   $trans = App\SavingsTransactions::where('user_id',$trsanctions->user_id)->where('plan_id',$trsanctions->plan_id)->where('payment_type','!=',null)->get();
                                   ?>
                            <td>{{$plan->plan}}</td>
                                       
                        </tr>
                        @if($trsanctions->plan_id!="3")
                        <tr>
                            <th>Weight:</th>
                            <td>{{$trsanctions->weight}} gm</td>
                                       
                        </tr>
                        @endif
                        @if($plan->id!="3")
                         <tr>
                            <th>Accumulated Weight:</th>
                            <?php $acc_weight = $trans->sum('weight');
                        ?>
                            <td>{{$acc_weight}} gms</td>
                                       
                        </tr>
                        @endif
                         @if($trsanctions->plan_id=="1")
                         <tr>
                            <th>Today's Rate</th>
                            
                            <td>Gold : {{$price->gold_price}}</td>
                                       
                        </tr>
                         @elseif($trsanctions->plan_id=="2")
                         <tr>
                            <th>Today's Rate</th>
                            
                            <td>Silver : {{$price->silver_price}}</td>
                                       
                        </tr>
                        @else
                        <tr>
                             <th>Today's Rate</th>
                            
                            <td>Silver :{{$price->silver_price}} Gold:{{$price->gold_price}} gms</td>
                        </tr>
                        @endif
                        <tr>
                            <th>Amount:</th>
                            <td>₹ {{$trsanctions->amount}}</td>
                                       
                        </tr>
                         
                         <tr>
                            <th>Total:</th>
                            <?php
                                $total = $trsanctions->amount;
                            ?>
                            <td>₹ {{$total}}</td>
                                       
                        </tr>
                         <input type="hidden" name="transactionId" value="{{$trsanctions->id}}">
                        
                        <input type="hidden" name="planId" value="{{$trsanctions->plan_id}}">
                         <tr class="order-total">
                                        <th>Payment Mode</th>
                                        <td><label class="radio-inline">
                                  <input type="radio" name="payment" value="Bank" onclick="paymentChange(this.value)" required>&nbsp;Bank
                                </label><br><br>
                                <label class="radio-inline">
                                  <input type="radio" name="payment" value="gpay" onclick="paymentChange(this.value)" required>&nbsp;Gpay
                                </label><br><br>
                                <label class="radio-inline d-none">
                                  <input type="radio" name="payment" value="whatsapp" onclick="paymentChange(this.value)" required>&nbsp;Whatsapp
                                </label>
                                <label class="radio-inline">
                                  <input type="radio" name="payment" value="online" onclick="paymentChange(this.value)" required>&nbsp;Razorpay
                                </label><br><br>
                            </td>
                                    </tr>
                    </table>
                     </div>   
                   
            </div>
            <div class="col-md-3 pt-5">
                    
                            
                            <div class="modal" id="gpay" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Gpay</h4>
                    
                                    </div>
                                     <div class="modal-body">
                                <img src="{{url('/assetsnew/img/Gpay.jpg')}}"   class="img-fluid" style="width:90%;height:50%" ><br>
                                <table  class="card p-3"><br><br>
                                <tr>
                                    <th>Gpay No  </th>
                                    <td>9840146088</td>
                                </tr>
                                <tr>
                                    <th>Name  </th>
                                    <td>S SRIRAM</td>
                                </tr>
                                 <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no" class="form-control" style="border-radius: 12px;" ></td>
                                </tr>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no" class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table>
                                <input type="hidden" name="payment_mode_gpay" value="UPI/gpay"><br><br>
                                 <input type="submit" id="Gpaybutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                                </div>
                                </div>
                                </div>
                                
                            </div>
                             <div class="modal" id="whatsapp" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                               <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeWhatsappModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Whatsapp</h4>
                    
                                    </div>
                                     <div class="modal-body">
                                <img src="{{url('/assetsnew/img/Whatsapp payment.jpg')}}"  class="img-responsive"  class="img-fluid" style="width:90%;height:50%"><br><br>
                                <table   class="card p-3">
                                <tr>
                                    <th>Whatsapp No   </th>
                                    <td>9840146088</td>
                                </tr>
                                <tr>
                                    <th>Name  </th>
                                    <td>B SEKAR</td>
                                </tr>
                             <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no_whatsapp"  class="form-control"  style="border-radius: 12px;"></td>
                                </tr><br>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no_whatsapp"  class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table>
                                <input type="hidden" name="payment_mode" value="UPI/whatsapp">
                                 <input type="submit" id="Whatsappbutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                                
                            </div>
                            </div>
                            </div>
                            </div>
                             <div  class="modal" id="Bank" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true" id="Bank"  class="card p-3">
                             <div class="modal-dialog">

                                <div class="modal-content">
                    
                                    <div class="modal-header">
                    
                                        <button type="button" class="close" onclick="closeBankModal('gpay')">&times;</button>
                    
                                        <h4 class="modal-title" id="myModalLabel">Bank</h4>
                    
                                    </div>
                                     <div class="modal-body">
                              <table >
                                   <tr>
                                    <th>Bank Name</th>
                                    <td>City Union Bank Ltd</td>
                                </tr>
                               <tr>
                                    <th>Acc No</th>
                                    <td>510909010259987</td>
                                </tr>
                                 <tr>
                                    <th>Branch Details</th>
                                    <td>Chennai T Nagar,  <br>No 48, Mahalakshmi Street,  <br>Chennai - 600017</td>
                                </tr>
                                <tr>
                                    <th>Name</th>
                                    <td>OM SAIRAM JEWELLERY PALACE</td>
                                </tr>
                                
                                <tr>
                                    <th>IFSC No</th>
                                    <td>CIUB0000001</td>
                                </tr>
                                <tr>
                                    <th>Payment Reference No</th>
                                    <td><input type="text" name="reference_no_bank"  class="form-control"  style="border-radius: 12px;"></td>
                                </tr>
                            
                                <tr>
                                    <th>Bank Name</th>
                                    <td><input type="text" name="bank_name"  class="form-control" style="border-radius: 12px;" ></td>
                                </tr>
                                <tr>
                                    <th>Mobile No</th>
                                    <td><input type="text" name="mobile_no_bank"  class="form-control" style="border-radius: 12px;" maxlength="10"  onkeypress="return onlyNumberKey(event)"></td>
                                </tr>
                            </table><br>
                               <input type="submit" id="Bankpaybutton" class="btn btn-primary pull-left btn-checkout" style="border-radius: 12px;display: none;" value="Pay" ><br>
                            </div>
                            </div>
                            </div>
                            </div><br>
                     
                 
                  
            </div>
            
        </div>
        </form>
        <div class="row">
            <div class="col-md-3  ">
                  
            </div>
            <div class="col-md-6 ">
<div id="razorpay"  style="display:none">
                                 <p style="font-weight:bolder;color:red"> For razor pay 3% extra charges will be added.</p>
                            </div>
                  <a href="{{ route('savings.razorpay') }}" class="btn btn-success btn-checkout" style="display:none" id="razorpay_next">Next</a>
            </div>
        </div>
        

        
    </div>
</div>

<script>
   
   function paymentChange(value)
    {
        console.log(value);
        if(value=="online")
        {
            
            form = document.getElementById('payment_form');
            form.action = '';
            var r = document.getElementById("razorpay");
            r.style.display = "block";
             var r = document.getElementById("Bankpaybutton");
            r.style.display = "none";
             var r = document.getElementById("Whatsappbutton");
            r.style.display = "none";
             var r = document.getElementById("Gpaybutton");
            r.style.display = "none";
             var x = document.getElementById("razorpay_next");
                 x.style.display = "block";
              
        }
        else if(value=="gpay")
        {
             
            form = document.getElementById('payment_form');
            form.action = '{{ route('savings.pay.online') }}';
            $('#gpay').modal('show');
             var r = document.getElementById("razorpay_next");
            r.style.display = "none";
             
             var r = document.getElementById("razorpay");
            r.style.display = "none";
             var r = document.getElementById("Gpaybutton");
            r.style.display = "block";
           
        }
         else if(value=="whatsapp")
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('savings.pay.online') }}';

            
            var rx = document.getElementById("razorpay_next");
            rx.style.display = "none";
             var r1 = document.getElementById("razorpay");
            r1.style.display = "none";
             
             var rr = document.getElementById("Whatsappbutton");
            rr.style.display = "block";
           $('#whatsapp').modal('show');
        }      
        
        else
        {
            form = document.getElementById('payment_form');
            form.action = '{{ route('savings.pay.online') }}'; 
        
             var r = document.getElementById("razorpay_next");
            r.style.display = "none";
             var r = document.getElementById("razorpay");
            r.style.display = "none";
             
             var r = document.getElementById("Bankpaybutton");
            r.style.display = "block";
           $('#Bank').modal('show');
              
        }
        
    }
</script>
<script>
    function onlyNumberKey(evt) {
          
        // Only ASCII character in that range allowed
        var ASCIICode = (evt.which) ? evt.which : evt.keyCode
        if (ASCIICode > 31 && (ASCIICode < 48 || ASCIICode > 57))
            return false;
        return true;
    }
    
    function closeModal(id)
    {
        console.log('#gpay');
        $("#gpay").modal('hide');
    }
    
    function closeWhatsappModal(id)
    {
        $("#whatsapp").modal('hide');
    }
    function closeBankModal(id)
    {
        $("#Bank").modal('hide');
    }
</script>
@endsection