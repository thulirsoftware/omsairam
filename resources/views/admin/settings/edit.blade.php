@extends('layouts.app')
@section('content')

  <div class="content-wrapper">
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1>Settings</h1>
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
                <h3 class="card-title">Settings</h3>
              </div>
              
                  @csrf
                 
                  @if($settings)
                  <form role="form" method="post" class="col-md-6" action="{{ route('setting.update') }}" enctype="multipart/form-data">
                    <div class="card-body">
                      <div class="form-group">
                        <label for="exampleInputEmail1">GST IN</label>
                        <input type="text" class="form-control" name="gst_in" placeholder="Enter GST IN" value="{{ old('gst_in', $settings->gst_in) }}" required="">
                        @if ($errors->has('name')) 
                            <span class="error" for="site" style="display: inline-block;color:red;">{{ $errors->first('name') }}</span>
                        @endif
                      </div>
                      <div class="form-group">
                        <label for="exampleInputPassword1">Category Menu</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" onChange="displayImage(this)" name="category_menu" class="custom-file-input" id="exampleInputPassword1" required="">
                                <label class="custom-file-label" for="exampleInputFile">Choose Image</label>
                            </div>
                        </div>
                        <br>                        
                        <img class="pull-right" src="{{ @$settings->ImageUrl }}" onClick="triggerClick()" id="profile_display" height="100px" width="100px">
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
                      <button type="submit" class="btn btn-primary">Update</button>
                    </div>
              </form>
                  @else
                    <form role="form" method="post" class="col-md-6" action="{{ route('setting.update') }}" enctype="multipart/form-data">
                      <div class="card-body">
                        <div class="form-group">
                          <label for="exampleInputEmail1">GST IN</label>
                          <input type="text" class="form-control" name="gst_in" placeholder="Enter GST IN" required="">
                          @if ($errors->has('name')) 
                              <span class="error" for="site" style="display: inline-block;color:red;">{{ $errors->first('name') }}</span>
                          @endif
                        </div>

                        <div class="form-group">
                        <label for="exampleInputPassword1">Category Menu</label>
                        <div class="input-group">
                            <div class="custom-file">
                                <input type="file" onChange="displayImage(this)" name="category_menu" class="custom-file-input" id="exampleInputPassword1" required="">
                                <label class="custom-file-label" for="exampleInputFile">Choose Image</label>
                            </div>
                        </div>
                        <br>                        
                        <img class="pull-right" src="" onClick="triggerClick()" id="profile_display" height="100px" width="100px">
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
                  @endif
                
                  
                  
                  
                

                
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
@endsection