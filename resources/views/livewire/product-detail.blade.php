<div>
    <div>
        <div class="col-sm-9">
            <img 
            style="width: 40%; max-height: 230px; object-fit: contain;"
            src="{{ asset('storage/'.$record->image  ) }}" alt="">
            <div>
                {{ $record->name }}
            </div>
            <div>
                {{ $record->detail }}
            </div>
            <div>
                <del>{{ $record->price }}</del>
                {{ $record->sale_price }}
            </div>

            <div class="my-3">
                @foreach($record->rates as $rate)
                    <div class="bg-info mb-3 p-2">
                        @if($rate->rate == "5")
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        @elseif($rate->rate == "4")
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        @elseif($rate->rate == "3")
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        @elseif($rate->rate == "2")
                        <i class="bi bi-star-fill"></i>
                        <i class="bi bi-star-fill"></i>
                        @elseif($rate->rate == "1")
                        <i class="bi bi-star-fill"></i>
                        @endif
                        <div>
                            {{ $rate->comment }}
                        </div>
                        - {{ $rate->user->name }}
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-sm-3">

        </div>
    </div>
</div>
