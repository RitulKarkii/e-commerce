<div>
    <div class="row">
        <div class="col-sm-12">
            <div class="card">
                <div class="card-body">
                    @php 
                    $sum=0;
                    @endphp

                    @foreach($records as $record)
                    @php 
                    $sum = $sum + $record->product->sale_price * $record->qty;
                    @endphp

                    <div class="shadow d-flex justify-content-evenly">
                        <div>
                            <img 
                            style="width: 80px;"
                            src="{{asset('storage/'. $record->product->image)}}" alt="">
                            <div>
                                {{ $record->product->name }}
                            </div>
                            <div>
                                <del>{{ $record->product->price }}</del>
                                {{ $record->product->sale_price }}
                            </div>
                        </div>

                        <div class="d-flex align-items-center gap-2">
                            <button wire:click="decrement({{ $record->id }})">-</button>
                            {{ $record->qty }}
                            <button wire:click="increment({{ $record->id }}, {{ $record->product_id }})">+</button>
                        </div>

                        <div class="d-flex flex-column align-items-center">
                            <div>
                            {{ $record->product->sale_price * $record->qty }}
                            </div>

                            <div>
                                <button 
                                type="button" 
                                wire:confirm="Are you sure to remove this item?"
                                wire:click="removeItem({{ $record->id }})">Remove</button>
                            </div>
                        </div>

                    </div>
                    @endforeach
                </div>
            </div>
            
            <!-- card -->
             <div class="float-end">
                <div>
                    Grand Total: {{ $sum }}
                </div>

                <div>
                    <a 
                        href="{{ url('checkout') }}"
                        type="button" class="btn btn-primary">
                        Checkout
                    </a>
                </div>
             </div>
        </div>
    </div>


    @script
    <script>
        $wire.on('success', (res) => {
            // alert(res.message);
            Swal.fire({
                title: "Good job!",
                text: res.message,
                icon: "success"
                });
        });

        $wire.on('error', (res) => {
            // alert(res.message);
            Swal.fire({
                title: "Failed",
                text: res.message,
                icon: "error"
                });
        });
    </script>
@endscript
</div>
