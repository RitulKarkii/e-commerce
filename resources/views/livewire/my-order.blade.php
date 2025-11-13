<div>
    @foreach($records as $record)
        <div class="card mb-4">
            <div class="card-body">
                <div>
                    User information <hr>
                    Name: {{ $record->user->name }} <br>
                    <div>
                       <strong> Delivery Details:</strong>
                        <div>
                            State: {{ $record->user->user_detail->state }}
                        </div>
                        <div>
                            District {{ $record->user->user_detail->district }}
                        </div>
                        <div>
                            Pincode: {{ $record->user->user_detail->pincode }}
                        </div>
                        <div>
                            Location: {{ $record->user->user_detail->location }}
                        </div>
                        <div>
                            Local address: {{ $record->user->user_detail->local_address }}
                        </div>
                        <div>
                            office address: {{ $record->user->user_detail->office_address }}
                        </div>
                    </div>
                    <!-- user detail end -->

                    <div>
                        <strong>Payment details</strong>
                        <div>
                            Payment status: {{ $record->payment->status }}
                        </div>
                        <div>
                            Payment request id: {{ $record->payment->payment_request_id }}
                        </div>
                        <div>
                            Payment id: {{ $record->payment->payment_id }}
                        </div>
                    </div>
                    <!-- payment details -->

                    <div>
                        <strong>Order details</strong>
                        @foreach($record->order_details as $order_detail)
                            <div class="bg-info">
                                <div>
                                    Product: {{ $order_detail->product->name }}
                                </div>
                                <div>
                                    Price: {{ $order_detail->price }}
                                </div>

                                <div>
                                    Sale Price: {{ $order_detail->sale_price }}
                                </div>

                                <div>
                                    Qty: {{ $order_detail->qty }}
                                </div>

                                <a 
                                wire:navigate
                                href="{{ url('rate-item/'.$order_detail->product_id  ) }}">Rate this item</a>
                            </div>
                        @endforeach
                    </div>

                </div>
            </div>
            <!-- card body end -->
        </div>
    @endforeach
</div>
