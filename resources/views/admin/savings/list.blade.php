@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Savings List</h1>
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
                                    <th>Customer Id</th>
                                    <th>Plan Name</th>
                                    <th>Name</th>
                                   
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($savings as $i => $users)
                                <tr>
                                    <?php 
                                        $plan = App\SavingsCfg::where('id',$users->plan_id)->first();
                                         $user = App\User::where('id',$users->user_id)->first()
                                    ?>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ $users->customer_id }}</td>
                                    <td>{{ $plan->plan }}</td>
                                   
                                    <td>{{ $user->name }}</td>
                                    
                                    <td>
                                        <a
                                            href="{{ route('savings.transaction.list', ['user_id' => $users->user_id]) }}"><span
                                                class="badge bg-danger"><i class="fas fa-edit"></i></span></a>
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

<script>
function changeStatus(product_id, id) {
    var status = $('#status-' + id).val();
    var url = "{{ url('admin/review/update') }}" + '/' + product_id + '/' + id + '/' + status;
    window.location = url;
}
</script>

@endsection