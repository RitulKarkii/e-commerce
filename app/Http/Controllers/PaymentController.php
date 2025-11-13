<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payment;
class PaymentController extends Controller
{
    public function payment(Request $request){

        $payment_id = $request->input("payment_id");
        $payment_request_id = $request->input("payment_request_id");
        $payment_status = $request->input("payment_status");

        // get payment detail with the help of payment request id

        $payment = Payment::where("payment_request_id", $payment_request_id)->first();

        if($payment){
            $payment->payment_id = $payment_id;
            $payment->status = $payment_status;
            $payment->save();
            return redirect(url("my-orders"));
        }

    }
}
