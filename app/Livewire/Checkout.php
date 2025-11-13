<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\UserDetail;
use App\Models\Payment;
use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;

class Checkout extends Component
{
    public $state;
    public $district;
    public $pincode;
    public $location;
    public $mobile;
    public $local_address;
    public $office_address;

    public $user_detail;

    public $totalAmount;

    public $carts=[];


    public function mount(){
        // get old checkout address
        $user_detail = UserDetail::where("user_id",Auth::user()->id)->first();
        // if user detail exist
        if($user_detail){
            $this->user_detail = $user_detail;
            $this->state = $user_detail->state;
            $this->district = $user_detail->district;
            $this->pincode = $user_detail->pincode;
            $this->location = $user_detail->location;
            $this->mobile = $user_detail->mobile;
            $this->local_address = $user_detail->local_address;
            $this->office_address = $user_detail->office_address;
        }

        // fetch all carts records which are added by the user.

        $carts = Cart::with(["product"])->where("user_id", Auth::user()->id)->get();
        $totalAmount = 0;

        foreach($carts as $cart){
            $totalAmount+= $cart->product->sale_price * $cart->qty;
            $data=[
                "product_id"=> $cart->product_id,
                "qty"=>$cart->qty,
                "price"=>$cart->product->price,
                "sale_price"=>$cart->product->sale_price
            ];

            array_push($this->carts, $data);


        }

        $this->totalAmount = $totalAmount;



    }

    #[Layout('components.layouts.adminLayout')] 
    public function render()
    {
        return view('livewire.checkout');
    }
   
    public function payNow(){
        $this->validate([
            "state"=>"required",
            "district"=>"required",
            "pincode"=>"required",
            "location"=>"required",
            "mobile"=>"required",
            "local_address"=>"required",
            "office_address"=>"required"
        ]);

        // if user detail exist then only update
        if($this->user_detail){
            $this->user_detail->state = $this->state;
            $this->user_detail->district = $this->district;
            $this->user_detail->pincode = $this->pincode;
            $this->user_detail->location = $this->location;
            $this->user_detail->mobile = $this->mobile;
            $this->user_detail->local_address = $this->local_address;
            $this->user_detail->office_address = $this->office_address;
            $this->user_detail->save();
        }
        else{
             // otherwise create new user detail
             $user_detail = new UserDetail;
            $obj->user_id = Auth::user()->id;
            $obj->state = $this->state;
            $obj->district = $this->district;
            $obj->pincode = $this->pincode;
            $obj->location = $this->location;
            $obj->mobile = $this->mobile;
            $obj->local_address = $this->local_address;
            $obj->office_address = $this->office_address;
            $obj->save();
        }


        // run the any payment api

   

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://test.instamojo.com/api/1.1/payment-requests/');
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER,
                    array("X-Api-Key:test_2b1bbf15aa2257f188b9e2f376f",
                        "X-Auth-Token:test_c0801ba3bac393079d3007aa181"));
        $payload = Array(
            'purpose' => 'product',
            'amount' => $this->totalAmount,
            'phone' => $this->mobile,
            'buyer_name' => Auth::user()->name,
            'redirect_url' => url("/payment"),
            'send_email' => true,
            'webhook' => 'http://www.example.com/webhook/',
            'send_sms' => true,
            'email' => 'foo@example.com',
            'allow_repeated_payments' => false
        );
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        $response = curl_exec($ch);
        curl_close($ch); 

        $data = json_decode($response, true);
        $longurl = $data["payment_request"]["longurl"];



        // create payment
        $payment = new Payment;
        $payment->payment_request_id = $data["payment_request"]["id"];
        $payment->amount = $this->totalAmount;
        $payment->save();

        // now create order

        $order = new Order;
        $order->user_id = Auth::user()->id;
        $order->payment_id = $payment->id;
        $order->amount = $this->totalAmount;
        $order->save();

        // now create order details

        foreach($this->carts as $cart){
            $order_detail = new OrderDetail;
            $order_detail->order_id = $order->id;
            $order_detail->product_id = $cart['product_id'];
            $order_detail->qty = $cart['qty'];
            $order_detail->price = $cart['price'];
            $order_detail->sale_price = $cart['sale_price'];
            $order_detail->save();
        }

        // empty the cart

        Cart::where("user_id", Auth::user()->id)->delete();

        // return redirect(url("my-orders"));

        return redirect($longurl);
       

       


    }
}
