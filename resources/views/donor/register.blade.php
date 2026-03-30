@extends('layouts.app')

@section('title', 'Register - Christian Aid')

@section('content')
<div class="container py-5">
<div class="row justify-content-center">
    <div class="col-12 col-sm-11 col-md-9 col-lg-7">
        <div class="card shadow border-0" style="border-radius:16px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="text-center mb-4">Register as Donor</h2>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('donor.register.submit') }}" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name" class="form-control" value="{{ old('first_name') }}" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-control" value="{{ old('last_name') }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" id="email" class="form-control" value="{{ old('email') }}" required>
                        <span id="email-status" class="text-danger"></span>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" value="{{ old('phone_number') }}" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 py-2">Register</button>

                    <hr class="my-4">
                    <p class="text-center">Already have an account? <a href="{{ route('donor.login') }}">Sign In</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    $('#email').on('blur', function() {
        var email = $(this).val();
        if (email) {
            $.get('{{ route("donor.check.email") }}', { email: email }, function(response) {
                if (response.status === 'exists') {
                    $('#email-status').text('This email is already registered.');
                } else {
                    $('#email-status').text('');
                }
            });
        }
    });
});
</script>
@endpush
