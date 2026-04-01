@extends('layouts.app-front-demo2')
@section('content')
<style>
.nav-tabs .nav-link {
    margin-bottom: -1px;
    background: none;
    border: 1px solid transparent;
    border-top-left-radius: 0.25rem;
    border-top-right-radius: 0.25rem;
    color: black;
}


.btn-primary {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
    border-radius: 20px;
}
.btn-primary:hover {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
}
.btn-primary:focus {
    color: #fff;
    background-color: #c72525;
    border-color: #c72525;
}
table {
    border-collapse: separate;
    border-spacing: 0 1em;
}

th {
  text-align: left;
}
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
            <div class="col-md-9 pt-5">
                <h5>OSR Saving Scheme</h5>
            <div class="">
              <ul class="nav nav-tabs" role="tablist">
   
   
                @foreach($savingsUsers as $i=>$saving)
                <?php 
                    $savings = \App\SavingsCfg::where('id',$saving->plan_id)->first();
                    if($i==0)
                    {
                        $class="nav-link active";
                        $tab_class="tab-pane fade show active";
                        $selected="true";


                    }
                    else
                    {
                        $class="nav-link";
                        $tab_class="tab-pane fade";
                        $selected="false";
                    }

                ?>
                

                 
                   <li class="nav-item">
                  <a class="{{$class}}" data-bs-toggle="tab" href="#{{$savings->plan}}-tab" id="{{$savings->plan}}" onclick="changeTab(this.id)">{{$savings->plan}}</a>
                </li>
                  @endforeach
                 
                </ul>
                <div class="tab-content" id="myTabContent">
                  @foreach($savingsUsers1 as $j=>$saving)
                  <?php
                    $savings = \App\SavingsCfg::where('id',$saving->plan_id)->first();
                    if($j==0)
                    {
                        $tab_class="container tab-pane active";
                    }
                    else
                    {
                        $tab_class="container tab-pane fade";
                    }
                ?>
                  <div class="{{$tab_class}}" id="{{$savings->plan}}-tab">
                    <?php
                        $trsanctions = \App\SavingsTransactions::where('user_id',auth()->user()->id)->where('plan_id',$savings->id)->get();
                        $paidTransactions = \App\SavingsTransactions::where('user_id',auth()->user()->id)->where('plan_id',$savings->id)->where('payment_type','!=',null)->get();
                    ?>
                        <table  class="table p-3">
                    <thead>
                        <tr>
                            <th>Sl.No</th>

                            <th>Start Date</th>
                            
                            <?php 
                            $dt = \Carbon\Carbon::now();
                            $today =  date('d/m/Y');
                            
                            
                            $plans = App\SavingsUsers::where('user_id',auth()->user()->id)->first();
                            $tarns = $trsanctions->first();
                                $acc_weight = $paidTransactions->sum('weight');
                                $acc_amount = $paidTransactions->sum('amount');?>
                            <th>Amount</th>
                            <th>Rate</th>
                            @if($saving->plan_id !=3)
                            <th>Weight</th>
                            @endif
                            <th>Reference No</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    @foreach($trsanctions as $i=>$trsanctions)
                        <tr>
                            <?php $plan = App\SavingsCfg::where('id',$trsanctions->plan_id)->first();
                            if($trsanctions->ended_at!=null)
                            {

                            $price = App\cfgGoldSilverPrice::whereDate('created_at', '=', date('y-m-d', strtotime($trsanctions->ended_at)))->orderby('id','desc')->first();
                            }
                            else
                            {
                                $price = App\cfgGoldSilverPrice::orderby('id','desc')->first();
                            }
                            
                            ?>
                            <td>{{$i+1}}</td>
                            @if($trsanctions->started_at!=null)
                             <?php 
                                    $data =  Carbon\Carbon::now()->addMonths($i);
                                    $data =  $data->toDateString();
                                ?>
                                    <td>{{$data}}</td>

                            @else
                                <?php 
                                    $data =  Carbon\Carbon::now()->addMonths($i);
                                    $data =  $data->toDateString();
                                ?>
                                    <td>{{$data}}</td>
                            @endif
                            <td>{{$trsanctions->amount}}</td>
                            
                             @if($trsanctions->status=="Pending" && $trsanctions->payment_type!=null)
                            
                              
                                    <td>{{$trsanctions->todays_rate}}</td>
                              
                                    
                            @else
                            <td></td>
                            
                            @endif
                            @if($savings->id !=3 && $trsanctions->payment_type!=null)
                                <td>{{$trsanctions->weight}} gm</td>
                                 @else
                                 <td></td>
                                
                            
                            @endif
                            
                               <td>{{$trsanctions->payment_reference_no}}</td>

                                @if($trsanctions->status=="Pending" && $trsanctions->payment_type!=null)
                                <td>Pending Verification
                                </td>
                                @else
                                    <td>{{$trsanctions->status}}
                                </td>
                                @endif
                                @if($trsanctions->payment_type==null && $trsanctions->status=="Pending")
                                     <td><a href="{{route('savings.joined.get', ['transaction_id' => $trsanctions->id ])}}" class="btn btn-primary">Pay</td>
                                
                                @else
                                 <td class="badge bg-success">{{$trsanctions->status}}</td>
                                @endif
                        </tr>
                       
                    @endforeach
                    <tr>
                        <td></td>
                        @if($savings->id !=3)
                             <td colspan="2">Accumulated Weight</td>
                        <td colspan="3">{{$acc_weight}} gms</td>
                        @else
                         <td colspan="2">Accumulated Amount</td>
                        <td colspan="3">{{$acc_amount}} </td>
                            @endif
                            
                       
                        </tr>
                    </table>
                  </div>
                  @endforeach
                 
                </div>

                  </div>   
            </div>
           
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
function changeTab(tabId)
{
    console.log('#'+tabId+'-tab');
     $('#myTabContent div').removeClass('active');
        var element = document.getElementById(tabId+'-tab');
        element.classList.remove("fade");
        var element = document.getElementById(tabId+'-tab');
        element.classList.add("active");

}
$(document).ready(function(){
    $("#myTab li:eq(1) a").tab("show"); // show second tab (0-indexed, like an array)
});
</script>
@endsection