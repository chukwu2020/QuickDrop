@extends('layout.app')

@section('content')
<!-- Start My Account Page -->
<div class="my-account-page ptb-120 overflow-hidden">
    <div class="container">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-8 col-md-12" data-cues="slideInRight" data-duration="800">
                <form action="{{ route('login') }}" method="POST" class="login-form bg-color-fffaeb radius-30 p-5 shadow-lg">
                    @csrf
                    <h3 class="mb-4 text-center text-primary">Log In To Your Account</h3>

                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control" 
                            value="{{ old('email') }}" 
                            placeholder="Enter your email">
                        @error('email')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control" 
                            placeholder="Enter your password">
                        @error('password')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <a href="{{ route('password.request') }}" class="text-decoration-none text-primary">
                            Forgot Your Password?
                        </a>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2">
                        Log In
                    </button>

                    <p class="mt-4 text-center">
                        Don’t have an account? 
                        <a href="{{ route('register') }}" class="text-primary fw-semibold">Create one</a>
                    </p>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End My Account Page -->
@endsection
