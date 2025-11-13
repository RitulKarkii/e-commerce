<div>

<div class="row">
    <div class="col-sm-4 mx-auto">
        <div class="card my-5">
            <div class="card-body">


            <form wire:submit="login">
                <div>
                    <label for="email">Email id</label>
                    <input type="text" wire:model="email" class="form-control">
                    @error("email")
                    <span>{{$message}}</span>
                    @enderror
                </div>
                <div>
                    <label for="password">Password</label>
                    <input type="text" wire:model="password" class="form-control">
                    @error("password")
                    <span>{{$message}}</span>
                    @enderror
                </div>
                <div class="p-3 text-center">
                    <button type="submit" class="btn btn-primary">Login</button>
                </div>

                <div>
                    <a href="{{ url('/register') }}">Does not have an account?</a>
                </div>
            </form>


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
