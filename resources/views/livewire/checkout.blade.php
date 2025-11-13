<div>
   <div class="row">
        <div class="col-sm-8 mx-auto">
            <form wire:submit="payNow">
                <div class="d-flex justify-content-evenly">
                    <div>
                        <label for="state">State</label>
                        <input type="text" class="form-control" wire:model="state">
                        @error("state")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="district">District</label>
                        <input type="text" class="form-control" wire:model="district">
                        @error("district")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="d-flex justify-content-evenly">
                    <div>
                        <label for="pincode">Pincode</label>
                        <input type="text" class="form-control" wire:model="pincode">
                        @error("pincode")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="location">Location</label>
                        <input type="text" class="form-control" wire:model="location">
                        @error("location")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>


                <div class="d-flex justify-content-evenly">
                    <div>
                        <label for="mobile">Mobile</label>
                        <input type="text" class="form-control" wire:model="mobile">
                        @error("mobile")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                    <div>
                        <label for="local_address">Local address</label>
                        <input type="text" class="form-control" wire:model="local_address">
                        @error("local_address")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-evenly">                  
                    <div>
                        <label for="office_address">Office Address</label>
                        <input type="text" class="form-control" wire:model="office_address">
                        @error("office_address")
                        <span class="text-danger">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-center my-4">
                    <button type="submit">Checkout {{ $totalAmount }}</button>
                </div>
            </form>
        </div>
   </div>
</div>
