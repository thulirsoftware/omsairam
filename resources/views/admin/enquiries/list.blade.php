@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0 text-dark">Enquiries</h1>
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
                        <table id="export" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Message</th>
                                    <th>Received</th>
                                    <th>Updated</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($enquiries as $i => $enquiry)
                                <tr>
                                    <td>{{ $i+1 }}</td>
                                    <td>{{ ucfirst($enquiry->name) }}</td>
                                    <td>{{ $enquiry->email }}</td>
                                    <td>{{ $enquiry->notes }}</td>
                                    <td>{{ $enquiry->created_at->format('d-m-Y H:i:s') }}</td>
                                    <td>{{ $enquiry->updated_at->format('d-m-Y H:i:s') }}</td>
                                    <td>
                                        <a
                                            href="{{ route('enquiry.edit', [ 'id' => $enquiry->id ]) }}"><span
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
    $(document).ready(function() {
        $('#export').DataTable( {
            dom: 'Blfrtip',
            buttons: [ { extend: 'excel', title: 'Enquiries List' } ],
            responsive: true,
            autoWidth: false
        } );
        $('.dt-button').html('<i class="fa fa-download" aria-hidden="true"></i> Export to Excel');
    } );
 </script>

<script>
function changeStatus(product_id, id) {
    var status = $('#status-' + id).val();
    var url = "{{ url('admin/review/update') }}" + '/' + product_id + '/' + id + '/' + status;
    window.location = url;
}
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