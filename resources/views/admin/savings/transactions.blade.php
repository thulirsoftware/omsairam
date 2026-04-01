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
                            <th>Sl.No</th>
                            <th>Plan Name</th>
                            <?php $plans = App\SavingsUsers::where('user_id',$user_id)->first(); ?>
                            @if($plans->plan_id ==1 || $plans->plan_id==2)
                            <th>Weight</th>
                            @else
                            <th>Amount</th>
                            @endif
                            <th>Reference No</th>
                            <th>status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                    @foreach($trsanctions as $i=>$trsanctions)
                        <tr>
                            <?php $plan = App\SavingsCfg::where('id',$trsanctions->plan_id)->first(); ?>
                            <td>{{$i+1}}</td>
                            <td>{{$plan->plan}}</td>
                            @if($plan->id ==1 || $plan->id==2)
                                <td>{{$trsanctions->weight}}</td>
                            @else
                                <td>{{$trsanctions->amount}}</td>
                            @endif
                               <td>{{$trsanctions->payment_reference_no}}</td>
                                 <td><span
                                            class="right badge @if($trsanctions->status == 'Paid') badge-success @elseif($trsanctions->status == 'Pending') badge-info @else badge-danger @endif">{{ $trsanctions->status }}</span>
                                    </td>
                                @if($trsanctions->payment_type!=null)
                                   <td>
                                        <select name="status" id="status-{{$trsanctions->id}}"
                                            onChange="changeStatus( {{$trsanctions->id}})">
                                            <option @if($trsanctions->status == 'Paid') selected @endif
                                                value="Paid">Paid</option>
                                            <option @if($trsanctions->status == 'Pending') selected @endif
                                                value="Pending">Pending</option>
                                          
                                        </select>
                                    </td>
                                @else
                                @endif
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
function changeStatus(transaction_id) {
    var status = $('#status-' + transaction_id).val();
    var url = "{{ url('admin/savings/update') }}" + '/' + transaction_id + '/' + status;
    window.location = url;
}
</script>
@endsection