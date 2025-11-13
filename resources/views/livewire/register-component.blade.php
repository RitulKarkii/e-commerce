
<div>
    <div class="row">
        <div class="col-sm-4 mx-auto">
            <div class="card">
                <div class="card-body">

                <form wire:submit="register">
                    <div>
                        <label for="name">Name</label>
                        <input type="text" wire:model="name" class="form-control">
                        @error("name")
                        <span>{{$message}}</span>
                        @enderror
                    </div>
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
                    <div class="p-3">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>

                    <div>
                    <a href="{{ url('/login') }}">Already have an account?</a>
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
    </script>
@endscript

</div>
