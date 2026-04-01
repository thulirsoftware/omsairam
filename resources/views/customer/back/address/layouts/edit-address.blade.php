
<form action="{{ route('customer.address.update') }}" method="post" class="form">
    <h5>Edit Address</h5>
    <div class="row">
        <div class="col-md-6">
            <div>
                <label>Address *</label>
                <textarea style="height: 206px;" class="form-control" name="address" required>{{ $address->address }}</textarea>
            </div>
        </div>
        <div class="col-md-6">            
            <div>
                <label>City *</label>
                <input type="text" class="form-control" name="city" value="{{ $address->city }}" onkeypress="return (event.charCode > 64 && event.charCode < 91) || (event.charCode > 96 && event.charCode < 123) || (event.charCode==32)" required="">
            </div>
            <div>
                <label>Post Code *</label>
                <input type="text" class="form-control" name="postcode" value="{{ $address->postcode }}"  maxlength="7"  onkeypress="return onlyNumberKey(event)" required>
            </div>
            <div>
                <label>Country *</label>
               <select class="form-control" id="country" name="country" required>
                    <option value="">Select Country</option>
                    @foreach($zones as $zone)
                        <option value="{{ $zone->type }}" {{ $zone->type == $address->country ? 'selected' : '' }}>
                            {{ $zone->type }}
                        </option>
                    @endforeach
                </select>
            </div>
            <input type="hidden" name="type" value="{{ $type }}">
            <input type="hidden" name="id" value="{{ $address->id }}">
        </div>
    </div>
    <div class="row">
    </div><br><br>
    <button type="submit" class="btn btn-primary btn-reveal-right">Save Changes <i class="d-icon-arrow-right"></i></button>
</form><br><br>
