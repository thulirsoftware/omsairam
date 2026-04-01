@extends('layouts.app')
@section('content')

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Rate Edit</h1>
          </div>
        </div>
      </div>
    </section>
    <section class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-md-12">
            <div class="card card-primary">
              <div class="card-header">
                <h3 class="card-title">Rate</h3>
              </div>
              <form role="form" method="post" class="col-md-6" action="{{ route('shipping.rate.update') }}">
                  @csrf
                  <input type="hidden" name="id" value="{{ $rate->id }}">
                <div class="card-body">
                  
                <div class="form-group">
                        <label for="exampleInputPassword1">Zone</label>
                        <select class="form-control" name="shipping_zone_id" required>
                            <option></option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}" @if($zone->id == $rate->shipping_zone_id) selected @endif>{{ $zone->type }}</option>
                            @endforeach
                        </select>
                    </div>

                  

                    <div class="form-group">
                        <label for="exampleInputEmail1">Fixed Rate</label>
                        <input type="number" required class="form-control" value="{{ $rate->fixed_rate }}" name="fixed_rate" placeholder="Enter Fixed Rate">
                    </div>

                  
                    <div class="form-group">
                        <label for="exampleInputPassword1">Status</label>
                        <select class="form-control" name="status" >
                            <option value="Active" @if('Active' == $rate->status) selected @endif>Active</option>
                            <option value="Inactive" @if('Inactive' == $rate->status) selected @endif>Inactive</option>
                        </select>
                    </div>
                </div>

                <div class="card-footer">
                  <button type="submit" class="btn btn-primary">Update</button>
                </div>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection