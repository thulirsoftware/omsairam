@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Zone List</h1>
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
                      
                        <table id="example1" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Type</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($zones as $i => $zone)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $zone->type }}</td>
                                    <td><span class="right badge @if($zone->status == 'Active') badge-success @else badge-danger @endif">{{ $zone->status }}</span></td>
                                    <td>
                                        <a href="{{ route('shipping.zone.edit', [ 'id' => $zone->id ]) }}"><span class="badge bg-danger"><i class="fas fa-edit"></i></span></a>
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

  @endsection
  