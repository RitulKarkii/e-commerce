<div>

    <div class="row my-2">
        <div class="col-sm-5 mx-auto">
            <input type="search" class="form-control" wire:model.live="search" placeholder="Search">
        </div>
    </div>

    <div class="container-fluid">
    <div class="row row-cols-1 row-cols-md-4 g-4">
        @foreach($records as $record)
        <div class="col">
            <div class="card">
            <a wire:navigate href="{{ url('product-details/'.$record->id  ) }}">
            <img
            style="width: 100%; height: 220px; object-fit:contain;"
            src="{{ asset('storage/'. $record->image) }}" class="card-img-top" alt="...">
            </a>
            <div class="card-body">
                <h5 class="card-title">
                    {{ $record->name }}
                </h5>
                <p class="card-text">
                    <del>{{ $record->price }}</del>
                    {{ $record->sale_price }}
                </p>
                <div>
                    <button 
                    wire:click="addCart({{ $record->id }})"
                    type="button" class="btn btn-primary btn-sm">Add Cart</button>
                </div>
            </div>
            </div>
        </div>
        @endforeach
    </div>
    <!-- row end -->
    </div>
    <!-- container end -->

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
