@extends('layouts.app')

@section('title', 'Make a Donation')

@section('content')
<div class="container py-5">
<div class="row justify-content-center">
    <div class="col-12 col-sm-10 col-md-7 col-lg-5">
        <div class="card shadow border-0" style="border-radius:16px;">
            <div class="card-body p-4 p-md-5">
                <h2 class="text-center mb-4">Make a Donation</h2>

                <form action="{{ route('payment.initialize') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Donation Amount (₦)</label>
                        <input type="number" name="amount" class="form-control" min="100" value="1000" required>
                    </div>

                    <button type="submit" class="btn btn-danger w-100 py-2">Proceed to Payment</button>
                </form>
            </div>
        </div>
    </div>
</div>
</div>
@endsection
