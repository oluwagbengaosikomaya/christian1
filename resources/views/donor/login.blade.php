@extends('layouts.app')

@section('title', 'Login - Christian Aid')

@section('content')
<div class="container py-5">
<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="card shadow border-0" style="border-radius:16px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="text-center mb-4">Donor Login</h2>

                @if($errors->any())
                    <div class="alert alert-danger">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form action="{{ route('donor.login.submit') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 py-2">Login</button>

                    <hr class="my-4">
                    <p class="text-center">Don't have an account? <a href="{{ route('donor.register') }}">Register</a></p>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
