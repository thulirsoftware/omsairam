@extends('layouts.app-front')
@section('content')
<main class="main account">
    <div class="page-header" style="background-image: url('/images/page-header.jpg'); background-color: #3C63A4;">
        <h1 class="page-title">Add Mobile No</h1>
    </div>
    <!-- End PageHeader -->
    <div class="col-md-12">
        <div class="row login-form">
            <div class="col-md-3"></div>
            <div class="login-popup col-md-6">
                <div class="form-box">
                    <h4>Add Your Mobile Number</h4>
                    <div class="tab-pane active" id="signin">
                       
                            <form class="login100-form" method="POST" action="{{route('mobile.save')}}">
                                @csrf
                                <div class="form-group">
                                    <input class="form-control" type="hidden" name="email" value="{{ Auth::user()->email }}" required>
                                    <input class="form-control" type="hidden" name="form" value="1" required>
                                    <label>Mobile No</label>
                                    <input class="form-control" type="hidden" name="id" value="{{$user_id}}" required>
                                    <input class="form-control" type="number" name="mobile" placeholder="Enter Mobile No..." required>
                                </div>

                                <div class="form-footer">
                                    <div class="form-checkbox">
                                        <input type="checkbox" class="custom-checkbox" id="signin-remember"
                                            name="signin-remember" />
                                    </div>
                                    <a href="{{ url('login') }}" class="lost-link font-secondary">Login</a>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">
                                Submit
                                </button>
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