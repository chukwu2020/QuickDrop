@extends('layout.app')

@section('content')



<!-- Start My Account Page -->
<div class="my-account-page ptb-120 overflow-hidden">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8 col-md-12" data-cues="slideInRight" data-duration="800">
                <form action="{{ route('login') }}" method="POST" class="login-form bg-color-fffaeb radius-30">
                    @csrf
                    <h3>Log In To Your Account</h3>

                    <div class="row">
                        <div class="mb-3 col-md-12">
                            <label for="">Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="Email">
                            <span class="text-danger">@error('email') {{ $message }} @enderror</span>
                        </div>

                        <div class=" mb-3 col-md-12">
                            <label for="">Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Password">
                            <span class="text-danger">@error('password') {{ $message }} @enderror</span>
                        </div>
                    </div>

                    <div class="d-flex login-warp gap-4 align-items-center justify-content-between">
                       
                        <div>
                            <a href="{{ route('password.request') }}" class="password">Forgot Your Password?</a>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">Log In</button>

                   


                    <p>Don’t Have An Account? <a href="{{ route('register') }}" style="font-size: 1rem;">Create</a></p>

                </form>
            </div>
        </div>
    </div>
</div>

<!-- End My Account Page -->

@endsection
