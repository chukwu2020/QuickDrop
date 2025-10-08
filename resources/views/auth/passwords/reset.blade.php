@extends('layout.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header">Verify OTP & Reset Password</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('password.otp.verify') }}">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email }}">

                        <div class="mb-3">
                            <label>Enter OTP</label>
                            <input type="text" name="otp" class="form-control" required>
                            @error('otp')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label>New Password</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password')<span class="text-danger">{{ $message }}</span>@enderror
                        </div>

                        <div class="mb-3">
                            <label>Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>

                        <button type="submit" class="btn btn-primary w-100" >Reset Password</button>
                    </form>


                      <!-- Request New OTP Button -->
                    <form method="POST" action="{{ route('resend.otp') }}" class="mt-3 text-end">
                        @csrf
                        <input type="hidden" name="email" value="{{ $email ?? session('otp_email') }}">
                        <button type="submit" class="btn btn-link">
                          
                             Didn't get the code? <span style="color: #0C3A30;">  Request New OTP</span> 
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
