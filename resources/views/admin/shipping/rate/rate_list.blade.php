@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Rate List</h1>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <div class="col-md-12">
            <div class="card">
              <div class="card-body">
                <div class="tab-content">

                    <!-- Taxes -->
                    <div class="tab-pane active">
                      
                        <table id="export" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Zone</th>
                                    <th>Rate Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($rates as $i => $rate)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $rate->zone->type }}</td>
                                    <td>{{ $rate->fixed_rate }}</td>
                                    <td><span class="right badge @if($rate->status == 'Active') badge-success @else badge-danger @endif">{{ $rate->status }}</span></td>
                                    <td>
                                        <a href="{{ route('shipping.rate.edit', [ 'id' => $rate->id ]) }}"><span class="badge bg-danger"><i class="fas fa-edit"></i></span></a>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

               
                </div>
              </div>
            </div>
          </div>

  </div>


  <!-- main Service add model -->
  <div class="modal fade" id="modal-lg">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Rate</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form role="form" method="post" class="col-md-12" action="{{ route('shipping.rate.save') }}">
                    @csrf

                    <div class="form-group">
                        <label for="exampleInputPassword1">Zone</label>
                        <select class="form-control" name="shipping_zone_id" required>
                            <option></option>
                            @foreach($zones as $zone)
                                <option value="{{ $zone->id }}">{{ $zone->digits }} ({{ $zone->type }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Minimum Weight</label>
                        <input type="integer" required class="form-control" name="minimum_weight" placeholder="Enter Minimum Weight">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Maximum Weight</label>
                        <input type="number" required class="form-control" name="maximum_weight" placeholder="Enter Maximum Weight">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputPassword1">Rate Type</label>
                        <select class="form-control" name="rate_type" >
                            <option value="Fixed">Fixed</option>
                            <option value="Slab">Slab</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Fixed Rate</label>
                        <input type="number" required class="form-control" name="fixed_rate" placeholder="Enter Fixed Rate">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Slab Rate</label>
                        <input type="number" required class="form-control" name="slab_rate" placeholder="Enter Slab Rate">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputEmail1">Slab</label>
                        <input type="number" required class="form-control" name="slab" placeholder="Enter Slab">
                    </div>

                    <div class="form-group">
                        <label for="exampleInputPassword1">Status</label>
                        <select class="form-control" name="status" >
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </form>
                </div>
            </div>
          <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
  <!-- main Service add model -->
 

 <script>
    $(document).ready(function() {
        $('#export').DataTable( {
            dom: 'Blfrtip',
            buttons: [ { extend: 'excel', title: 'Rate List' } ],
            responsive: true,
            autoWidth: false
        } );
        $('.dt-button').html('<i class="fa fa-download" aria-hidden="true"></i> Export to Excel');
    } );
 </script>

 <style>
 .dt-button{
    color: #fff;
    background-color: #F66469;
    border-color: #F66469;
    box-shadow: none;
    display: inline-block;
    font-weight: 400;
    text-align: center;
    vertical-align: middle;
    cursor: pointer;
    border: 1px solid transparent;
    padding: .375rem .75rem;
    font-size: 1rem;
    line-height: 1.5;
    border-radius: .25rem;
    transition: color .15s ease-in-out,background-color .15s ease-in-out,border-color .15s ease-in-out,box-shadow .15s ease-in-out;
 }
 .dt-button:hover{
    color: #fff;
    background-color: #0069d9;
    border-color: #f99195;
 }
 </style>
  @endsection
  