<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\GuestDonor;
use App\Models\DonorAmount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class PaymentController extends Controller
{
    private $paystackSecretKey = 'sk_test_d265bc76fd00c19e6c0d4abe534f7e3f817602aa';

    public function initializePayment(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $donor = Auth::guard('donor')->user();
        $amount = $request->amount * 100; // Convert to kobo
        $reference = time() . rand(100000, 999999);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'amount' => $amount,
            'email' => $donor->email,
            'reference' => $reference,
            'callback_url' => route('payment.callback'),
        ]);

        if ($response->successful()) {
            $data = $response->json();

            Payment::create([
                'payment_method' => 'card',
                'amount_paid' => $request->amount,
                'donor_id' => $donor->id,
                'reference_no' => $reference,
                'status' => 'pending',
            ]);

            return redirect($data['data']['authorization_url']);
        }

        return back()->with('error', 'Payment initialization failed');
    }

    public function handleCallback(Request $request)
    {
        $reference = $request->reference;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful()) {
            $data = $response->json();

            if ($data['data']['status'] === 'success') {
                $payment = Payment::where('reference_no', $reference)->first();
                
                if ($payment) {
                    $payment->update(['status' => 'completed']);
                    return redirect()->route('payment.success')->with('success', 'Payment successful!');
                }
            }
        }

        $payment = Payment::where('reference_no', $reference)->first();
        if ($payment) {
            $payment->update(['status' => 'failed']);
        }

        return redirect()->route('donor.profile')->with('error', 'Payment failed');
    }

    public function guestDonation(Request $request)
    {
        // If GET request, redirect to donate page
        if ($request->isMethod('get')) {
            return redirect()->route('donate');
        }

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'email' => 'required|email',
            'phone_number' => 'required|string',
            'amount' => 'required|numeric|min:1',
        ]);

        $amount = $request->amount * 100;
        $reference = time() . rand(100000, 999999);

        $guestDonor = GuestDonor::create([
            'first_name' => $request->first_name,
            'last_name' => $request->last_name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'amount' => $request->amount,
            'txn_id' => $reference,
            'payment_status' => 'pending',
        ]);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
            'Content-Type' => 'application/json',
        ])->post('https://api.paystack.co/transaction/initialize', [
            'amount' => $amount,
            'email' => $request->email,
            'reference' => $reference,
            'callback_url' => route('payment.guest.callback'),
        ]);

        if ($response->successful()) {
            $data = $response->json();
            return redirect($data['data']['authorization_url']);
        }

        return back()->with('error', 'Payment initialization failed');
    }

    public function handleGuestCallback(Request $request)
    {
        $reference = $request->reference;

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $this->paystackSecretKey,
        ])->get("https://api.paystack.co/transaction/verify/{$reference}");

        if ($response->successful()) {
            $data = $response->json();

            if ($data['data']['status'] === 'success') {
                $guestDonor = GuestDonor::where('txn_id', $reference)->first();
                
                if ($guestDonor) {
                    $guestDonor->update(['payment_status' => 'completed']);
                    return redirect()->route('payment.success')->with('success', 'Donation successful! Thank you!');
                }
            }
        }

        $guestDonor = GuestDonor::where('txn_id', $reference)->first();
        if ($guestDonor) {
            $guestDonor->update(['payment_status' => 'failed']);
        }

        return redirect()->route('home')->with('error', 'Payment failed');
    }

    public function success()
    {
        return view('payment.success');
    }
}
