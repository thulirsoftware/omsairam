@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Make To Order List</h1>
                </div>
            </div>
        </div>
    </div>
    <!-- /.content-header -->

    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="tab-content">

                    <!-- main Service -->
                    <div class="tab-pane active">
                        <table id="example1" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Name</th>
                                    <th>Mobile No</th>
                                    <th>Address</th>
                                    <th>Description</th>
                                    <th>Attachment</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($makeOrder as $i => $MakeOrder)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $MakeOrder->name }}</td>
                                    <td>{{ $MakeOrder->mobile }}</td>
                                    <td>{{ $MakeOrder->address }}</td>
                                    <td>{{ $MakeOrder->description }}</td>
                                    <td><a href="{{$MakeOrder->ImageUrl}}" target="_blank">
                                        <span class="badge bg-info">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                    </a></td>
                                    <!-- <td>  <a href="{{ $MakeOrder->attachment }}" target="_blank">
                                            <span class="badge bg-info">
                                                <i class="fas fa-eye"></i>
                                            </span>
                                        </a>
                                      </td> -->
                                    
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

<script>
function changeStatus(product_id, id) {
    var status = $('#status-' + id).val();
    var url = "{{ url('admin/review/update') }}" + '/' + product_id + '/' + id + '/' + status;
    window.location = url;
}
</script>

@endsection