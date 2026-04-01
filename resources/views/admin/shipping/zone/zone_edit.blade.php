@extends('layouts.app')
@section('content')

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Zone Edit</h1>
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
                <h3 class="card-title">Zone</h3>
              </div>
              <form role="form" method="post" class="col-md-6" action="{{ route('shipping.zone.update') }}">
                  @csrf
                  <input type="hidden" name="id" value="{{ $zone->id }}">
                <div class="card-body">
                  
                <div class="form-group">
                        <label for="exampleInputPassword1">Country</label>
                        <select class="form-control" name="type" required>
                            <option></option>
                            <option value="India" @if('India' == $zone->type) selected @endif>India</option>
                            <option value="Other" @if('Other' == $zone->type) selected @endif>Other</option>
                           
                        </select>
                    </div>

                  

                  <div class="form-group">
                      <label for="exampleInputPassword1">Status</label>
                      <select class="form-control" name="status" >
                          <option value="Active" @if('Active' == $zone->status) selected @endif>Active</option>
                          <option value="Inactive" @if('Inactive' == $zone->status) selected @endif>Inactive</option>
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