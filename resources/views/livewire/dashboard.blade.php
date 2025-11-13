    <div>

    <div class="row">
        <div class="col-sm-9"></div>


        <div class="col-sm-3">

        <div>
        <strong>Name:</strong>
         {{ Auth::user()->name  }}
        </div>

        @if(Auth::user()->user_type == "admin")
        <div>
            <a href="{{ url('/admin-dashboard') }}">Admin Dashboard</a>
        </div>
        @endif


        <br>

        @if(! is_null(Auth::user()?->profile))
        <img 
        style="width: 60px; height: 60px; border-radius:100%;"
        src="{{ asset('storage/'. Auth::user()?->profile) }}" alt="">
        @endif


        <hr>


        <form wire:submit="uploadData">

             <div wire:loading wire:target="profile">Uploading...</div>

            <div>
                @if ($profile) 
                    <img  
                    style="width:100px;"
                    src="{{ $profile->temporaryUrl() }}">
                @endif
            </div>

            <div class="mb-2">
                <label for="profile">Profile</label>
                <input type="file" wire:model="profile" class="form-control">
            </div>
            <div>
                <input type="submit" value="Upload" class="btn btn-sm btn-secondary">
            </div>
        </form>


        </div>


    </div>


</div>
