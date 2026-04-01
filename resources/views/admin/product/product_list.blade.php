@extends('layouts.app')
@section('content')
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Products List</h1>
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
                        <div class="add-button">
                            <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-lg">Add Product</button>
                        </div>
                        <br>
                        <table id="example1" class="table">
                            <thead>
                                <tr>
                                    <th>Sl No</th>
                                    <th>Category</th>
                                    <th>Subcategory</th>
                                    <th>Type</th>
                                    <th>Image</th>
                                    <th>Name</th>
                                    <th>Average Rating</th>
                                    <th>Rating Count</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($products as $p => $product)
                                <td>{{ $p+1 }}</td>
                                    <td>{{ @$product->category->category }}</td>
                                    <td>{{ $product->subcategory->subcategory }}</td>
                                    <td>{{ $product->type->type }}</td>
                                    <td>
                                        <a href="{{ $product->ThumbnailUrl }}" target="_blank" rel="noopener noreferrer">
                                            <img src="{{ $product->ThumbnailUrl }}" height="30px" width="30px">
                                        </a>
                                    </td>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->average_ratings }}</td>
                                    <td>{{ $product->ratings_count }}</td>
                                    <td><span class="right badge @if($product->status == 'Active') badge-success @else badge-danger @endif">{{ $product->status }}</span></td>
                                    <td>
                                        <a href="{{ route('product.edit', [ 'id' => $product->id, 'tab' => 'edit' ]) }}"><span class="badge bg-danger"><i class="fas fa-edit"></i></span></a>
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

  <!-- product add model -->
  <div class="modal fade" id="modal-lg">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">Add Products</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <form role="form" method="post" class="col-md-12" enctype="multipart/form-data" action="{{ route('product.save') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">

                                <div class="form-group">
                                    <label for="exampleInputPassword1">Category</label>
                                    <select class="form-control" name="category_id" onchange="loadSubcategory();" id="category_id" required>
                                        <option></option>
                                        @foreach($categories as $category)
                                        <option value="{{ $category->id }}">{{ $category->category }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputPassword1">Subcategory</label>
                                    <select class="form-control" name="subcategory_id" onchange="loadType();" id="subcategory_id" required>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputPassword1">Type</label>
                                    <select class="form-control" name="type_id" id="type_id" required>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="exampleInputEmail1">Name</label>
                                    <input type="text" required class="form-control" name="name" placeholder="Enter Name">
                                </div>

                              
                                <div class="form-group">
                                    <label for="exampleInputEmail1">GST</label>
                                    <input type="number" class="form-control" name="gst" placeholder="Enter GST">
                                </div> 

                              
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Show in Home</label>
                                    <div class="row">
                                        <div class="form-check">
                                            <input class="form-check-input" type="radio" value="Yes" name="show_in_home">
                                            <label class="form-check-label">Yes</label>
                                        </div>
                                        <div class="form-check">
                                            <input class="form-check-input" checked type="radio" value="No" name="show_in_home">
                                            <label class="form-check-label">No</label>
                                        </div>
                                    </div>
                                </div>       

                                <input type="hidden" name="status" value="Inactive">
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="exampleInputEmail1">Description</label>
                                    <div class="form-group">
                                        <textarea class="ckeditor form-control" name="description"></textarea>
                                    </div>
                                </div> 
                                
                                <div class="form-group">
                                    <label for="exampleInputPassword1">Thumbnail Image</label>
                                    <div class="input-group">
                                        <div class="custom-file">
                                            <input type="file" required onChange="displayImage(this)" name="thumbnail" class="custom-file-input" id="exampleInputPassword1">
                                            <label class="custom-file-label" for="exampleInputFile">Thumbnail Image</label>
                                        </div>
                                    </div>
                                    <br>                        
                                    <img class="pull-right" src="/images/no_image.png" onClick="triggerClick()" id="profile_display" height="100px" width="100px">
                                </div>

                                <script>
                                function triggerClick(e) {
                                    document.querySelector('#image').click();
                                }
                                function displayImage(e) {
                                    if (e.files[0]) {
                                        var reader = new FileReader();
                                        reader.onload = function(e){
                                        document.querySelector('#profile_display').setAttribute('src', e.target.result);
                                        }
                                        reader.readAsDataURL(e.files[0]);
                                    }
                                }
                                </script>
                                                               
                            </div>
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
  <!-- product add model -->
 
<script src="//cdn.ckeditor.com/4.14.1/standard/ckeditor.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('.ckeditor').ckeditor();
    });

    function loadSubcategory(){
        $('#subcategory_id').empty();
        $('#type_id').empty();
        var category_id = $('#category_id').val();
        var subCatArr = @json($subcategories);
        var filteredArray = subCatArr.filter(x => x.category_id == category_id);
        console.log('subcategory', filteredArray);
        $('#subcategory_id').append('<option value="">Select</option>');
        var options = filteredArray.forEach( function(item, index){
            $('#subcategory_id').append('<option value="'+item.id+'">'+item.subcategory+'</option>');
        });
    }

    function loadType(){
        $('#type_id').empty();
        var subcategory_id = $('#subcategory_id').val();
        var typeArr = @json($types);
        var filteredArray = typeArr.filter(x => x.subcategory_id == subcategory_id);
        console.log('subcategory', filteredArray);
        $('#type_id').append('<option value="">Select</option>');
        var options = filteredArray.forEach( function(item, index){
            $('#type_id').append('<option value="'+item.id+'">'+item.type+'</option>');
        });
    }

</script>

  @endsection
  


                    