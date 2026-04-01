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
                <a class="btn btn-success" href="{{route('savings.joined.view')}}"style="float: right;">View </a><br>
                <h5>OSR Saving Scheme</h5>
                <div class="be-sakar">
                    <form action="{{route('savings.join')}}" method="POST">
                    <div class="form-group">
                         <label for="company_no">Plan:</label>
                        <select class="form-select" name="plan" id="plan" onchange="SelectPlan(this.value);" required>
                             <option value="">Select Plan</option>
                            @foreach($savings as $saving)
                            <option value="{{ $saving->id }}">{{ $saving->plan }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group pt-3">
                         
                        <img id="plan1_pic" src="{{url('assetsnew/img/pic1.png')}}" alt="pic1" style="border-radius:5px;display: none;">
                         <img id="plan2_pic" src="{{url('assetsnew/img/pic2.png')}}" alt="pic2" style="border-radius:5px;display: none;">
                          <img id="plan3_pic" src="{{url('assetsnew/img/pic3.png')}}" alt="pic3" style="border-radius:5px;display: none;">
                    </div>
                     <div class="form-group pt-3" id="planGweight" style="display:none">
                          <label for="company_no">Gold Amount:</label>
                        <select class="form-select" name="planGweight" onchange="getWeight(this.value);">
                              <option value="">Select Amount</option>
                             <option value="500">500</option>
                             <option value="1000">1000</option>
                             <option value="2000">2000</option>
                             <option value="3000">3000</option>
                             <option value="4000">4000</option>
                             <option value="5000">5000</option>
                             <option value="6000">6000</option>
                             <option value="7000">7000</option>
                             <option value="8000">8000</option>
                             <option value="9000">9000</option>
                             <option value="10000">10000</option>
                        </select>
                    </div>
                     <div class="form-group pt-3" id="planSweight" style="display:none">
                          <label for="company_no">Silver Amount:</label>
                        <select class="form-select" name="planSweight"  onchange="getWeight(this.value);">
                              <option value="">Select Amount</option>
                             <option value="500">500</option>
                             <option value="1000">1000</option>
                             <option value="2000">2000</option>
                             <option value="3000">3000</option>
                             <option value="4000">4000</option>
                             <option value="5000">5000</option>
                             <option value="6000">6000</option>
                             <option value="7000">7000</option>
                             <option value="8000">8000</option>
                             <option value="9000">9000</option>
                             <option value="10000">10000</option>
                        </select>
                    </div>
                    
                    <div class="form-group pt-3" id="amount" style="display:none">
                         <label for="company_no">Amount:</label>
                         <select class="form-select" name="amount"  onchange="getWeight(this.value);">
                             <option value="">Select Amount</option>
                             <option value="500">500</option>
                             <option value="1000">1000</option>
                             <option value="2000">2000</option>
                             <option value="3000">3000</option>
                             <option value="4000">4000</option>
                             <option value="5000">5000</option>
                             <option value="6000">6000</option>
                             <option value="7000">7000</option>
                             <option value="8000">8000</option>
                             <option value="9000">9000</option>
                             <option value="10000">10000</option>
                        </select>
                    </div><br>
                        <h6 id="accumulated_weight"></h6>
                        <h6 id="accumulated_weight_silver"></h6>
                        <input type="hidden"  id="gold_price" value="{{$cfgPrices->gold_price}}">
                        <input type="hidden"  id="silver_price" value="{{$cfgPrices->silver_price}}"></h5>  
                     <input type="submit" id="paybutton" class="btn btn-primary pull-right btn-checkout" style="border-radius: 12px;" value="Join"><br>
                 </form>
                  </div>   
            </div>
            
        </div>
    </div>
</div>
<script>
    // function SelectPlan(plan)
    // {
    //     if(plan=="1")
    //     {
    //         var z = document.getElementById("planGweight");
    //         z.style.display = "block";
    //         var z = document.getElementById("planSweight");
    //         z.style.display = "none";
    //         var z = document.getElementById("amount");
    //         z.style.display = "none";
    //         var img1 = document.getElementById("plan1_pic");
    //         img1.style.display = "block";
    //         var img2 = document.getElementById("plan2_pic");
    //         img2.style.display = "none";
    //          var img3 = document.getElementById("plan3_pic");
    //         img3.style.display = "none";
           
    //     }
    //     else if(plan=="2")
    //     {
    //          var z = document.getElementById("planGweight");
    //         z.style.display = "none";
    //         var z = document.getElementById("planSweight");
    //         z.style.display = "block";
    //         var z = document.getElementById("amount");
    //         z.style.display = "none";
            
    //         var img1 = document.getElementById("plan1_pic");
    //         img1.style.display = "none";
    //         var img2 = document.getElementById("plan2_pic");
    //         img2.style.display = "block";
    //          var img3 = document.getElementById("plan3_pic");
    //         img3.style.display = "none";
    //     }
    //     else
    //     {
    //         var z = document.getElementById("planGweight");
    //         z.style.display = "none";
    //         var z = document.getElementById("planSweight");
    //         z.style.display = "none";
    //         var z = document.getElementById("amount");
    //         z.style.display = "block";
           
    //          var img1 = document.getElementById("plan1_pic");
    //         img1.style.display = "none";
    //         var img2 = document.getElementById("plan2_pic");
    //         img2.style.display = "none";
    //          var img3 = document.getElementById("plan3_pic");
    //         img3.style.display = "block";
    //     }
    // }
    function SelectPlan(plan) {
        var planGweight = document.getElementsByName("planGweight")[0];
        var planSweight = document.getElementsByName("planSweight")[0];
        var amount = document.getElementsByName("amount")[0];

        // Reset required attribute for all fields
        planGweight.removeAttribute("required");
        planSweight.removeAttribute("required");
        amount.removeAttribute("required");

        // Hide all fields initially
        document.getElementById("planGweight").style.display = "none";
        document.getElementById("planSweight").style.display = "none";
        document.getElementById("amount").style.display = "none";

        // Hide all images
        document.getElementById("plan1_pic").style.display = "none";
        document.getElementById("plan2_pic").style.display = "none";
        document.getElementById("plan3_pic").style.display = "none";

        // Show the relevant field and make it required
        if (plan == "1") {
            document.getElementById("planGweight").style.display = "block";
            planGweight.setAttribute("required", "true");
            document.getElementById("plan1_pic").style.display = "block";
        } 
        else if (plan == "2") {
            document.getElementById("planSweight").style.display = "block";
            planSweight.setAttribute("required", "true");
            document.getElementById("plan2_pic").style.display = "block";
        } 
        else {
            document.getElementById("amount").style.display = "block";
            amount.setAttribute("required", "true");
            document.getElementById("plan3_pic").style.display = "block";
        }
    }
    function getWeight(amount)
    {
        var plan = document.getElementById("plan").value;
        if(plan=="1")
        {
            var gold_price = document.getElementById("gold_price").value;
            accumulated_weight =  amount /gold_price;
        }
        else if(plan=="2")
        {
            var silver_price = document.getElementById("silver_price").value;
            accumulated_weight =  amount /silver_price;
        }
        else
        {
            var gold_price = document.getElementById("gold_price").value;
            accumulated_weight_gold =  amount /gold_price;

            var silver_price = document.getElementById("silver_price").value;
            accumulated_weight =  amount /silver_price;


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
</script>
@endsection