@extends('layouts.app-front')
@section('content')
<style>
    input[type=text] {
  background-color: #f6f6f6;
  border: none;
  color: #0d0d0d;
  padding: 15px 22px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
  font-size: 16px;
  width: 100%;
  border: 2px solid #f6f6f6;
  -webkit-transition: all 0.5s ease-in-out;
  -moz-transition: all 0.5s ease-in-out;
  -ms-transition: all 0.5s ease-in-out;
  -o-transition: all 0.5s ease-in-out;
  transition: all 0.5s ease-in-out;
  -webkit-border-radius: 5px 5px 5px 5px;
  border-radius: 5px 5px 5px 5px;
}

input[type=text]:focus {
  background-color: #fff;
  border-bottom: 2px solid #5fbae9;
}

input[type=text]:placeholder {
  color: #cccccc;
}
.btn-primary {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
    border-radius:5px;
    border: none;
}
.btn-primary:hover {
    color: #fff;
    border-color: #c72525;
    background-color: #c72525;
}
    </style>
<main class="main account pb-5">
  
    <!-- End PageHeader -->
    <div class="col-md-12">
        <div class="row login-form">
            <div class="col-md-3"></div>
            <div class="login-popup col-md-6">
                <div class="form-box">
                    @if (session('status'))
   <p class="alert alert-success">{{ session('status') }}</p>
@endif
                    <h5 class="text-center">Reset Password</h5>
                    <div class="tab-pane active" id="signin">
                        <form class="login100-form" method="POST" action="{{ route('password.email') }}">
                            @csrf
                            <div class="d-flex justify-content-center links pt-3">
                            <div class="form-group">
                                <input class="form-control" type="text" name="email" placeholder="Email address...">
                            </div>
                        </div>
                            @error('email') <span style="color:red;">{{ $message }}</span> @enderror

                           <div class="d-flex justify-content-center links pt-3">
                            <button type="submit" class="btn btn-primary btn-block">
                                Send Password Reset Link
                            </button>
                        </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-md-3"></div>
        </div>
    </div>
</main>

<style>
.login-popup {
    max-width: none;
}
</style>


@endsection