
<form action="{{ route('customer.address.add') }}" method="post" class="form">
            <div class="form-floating mb-3">
               
                <textarea class="form-control" id="address" name="address" required></textarea>
                 <label for="address">Address *</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" id="city" class="form-control" name="city" value=""  onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" required="">
                 <label for="city">City *</label>
            </div>
            <div class="form-floating mb-3">
                <input type="text" class="form-control" name="postcode" value="" id="pincode" maxlength="7"  onkeypress="return onlyNumberKey(event)" required>
                <label for="pincode">Post Code *</label>

            </div>
         <div class="form-floating mb-3">
                <select class="form-control" id="country" name="country" required>
                     <option value="">Select Country</option>
                    @foreach($zones as $zone)
                        <option value="{{$zone->type}}">{{$zone->type}}</option>
                    @endforeach
                </select>
                <i class="fas fa-caret-down"></i>
                <label for="country">Country *</label>
               
            </div> 
        </div>
    </div>
    <div class="row mb-3">
        <div class="col-lg-5">
        </div>
        <div class="col-lg-3">
         <button type="submit" class="btn btn-primary btn-reveal-right">Add Address <i class="d-icon-arrow-right"></i></button><br><br>
     </div>
    </div>
   
</form><br><br>