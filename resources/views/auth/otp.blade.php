@extends('layouts.app-front')
@section('content')
<main class="main account">
    <div class="page-header" style="background-image: url('/images/page-header.jpg'); background-color: #3C63A4;">
        <h1 class="page-title">{{ $title }}</h1>
    </div>
    <!-- End PageHeader -->
    <div class="col-md-12">
        <div class="row login-form">
            <div class="col-md-3"></div>
            <div class="login-popup col-md-6">
                <div class="form-box">
                    <h4>{{ $title }}</h4>
                    <div class="tab-pane active" id="signin">
                        @if($type == 'warning')
                            <form class="login100-form" method="POST" action="{{ route('verify.otp', ['type' => $type ]) }}">
                                @csrf
                                    <input class="form-control" type="hidden" name="email" value="{{ Auth::user()->email }}" required>
                                    <input class="form-control" type="hidden" name="form" value="1" required>

                            <span style="color:red;">{{ $message }}</span>

                                <div class="form-footer">
                                    <div class="form-checkbox">
                                        <input type="checkbox" class="custom-checkbox" id="signin-remember"
                                            name="signin-remember" />
                                    </div>
                                    <a href="{{ url('login') }}" class="lost-link font-secondary">Login</a>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">
                                Resend OTP
                                </button>
                            </form>
                        @endif

                        @if($type == 'verify')
                            <form class="login100-form" method="POST" action="{{ route('verify.otp', ['type' => $type ]) }}">
                                @csrf
                                <div class="form-group">
                                    <label>Enter OTP</label>
                                    <input class="form-control" type="hidden" name="email" value="{{ Auth::user()->email }}" required>
                                    <input class="form-control" type="hidden" name="form" value="2" required>
                                    <input class="form-control" type="number" name="otp" placeholder="Enter OTP..." required>
                                </div>

                            <span style="@if($class == 'warning') color:red; @else color:green; @endif">{{ $message }}</span>

                                <div class="form-footer">
                                    <div class="form-checkbox">
                                        <input type="checkbox" class="custom-checkbox" id="signin-remember"
                                            name="signin-remember" />
                                    </div>
                                    <a href="{{ url('login') }}" class="lost-link font-secondary">Login</a>
                                </div>
                                <button type="submit" class="btn btn-primary btn-block">
                                Verify OTP
                                </button>
                            </form>
                        @endif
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