<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Midtrans\Snap;
use Midtrans\Config;
use App\Models\Donation;

class DonationController extends Controller
{
    public function donate(Request $request)
    {
        Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        Config::$isProduction = false;
        Config::$isSanitized = true;
        Config::$is3ds = true;

        $donation = Donation::create([
            'name' => $request->name,
            'email' => $request->email,
            'amount' => $request->amount,
        ]);

        $params = [
            'transaction_details' => [
                'order_id' => 'DON-'.$donation->id,
                'gross_amount' => $donation->amount,
            ],
            'customer_details' => [
                'first_name' => $donation->name,
                'email' => $donation->email,
            ],
        ];

        $snapToken = Snap::getSnapToken($params);

        $donation->snap_token = $snapToken;
        $donation->save();

        return view('pay', compact('snapToken'));
    }
}