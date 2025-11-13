<div>
    <div class="card">
        <div class="card-body">

            <div>
                <img 
                style="width:100px;"
                src="{{ asset('storage/'. $product->image ) }}" alt="">
            </div>

            <form wire:submit="rateItem">
                <div>
                    <label for="rate">Rate value</label>
                    <select wire:model="rate" class="form-control">
                        <option value=""></option>
                        <option>1</option>
                        <option>2</option>
                        <option>3</option>
                        <option>4</option>
                        <option>5</option>
                    </select>
                    @error("rate")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>


                <div>
                    <label for="comment">Comment</label>
                    <textarea wire:model="comment" class="form-control"></textarea>
                    @error("comment")
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div>
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>
</div>
