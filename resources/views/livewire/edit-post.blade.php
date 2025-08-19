<div class="container">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <b>Edit Post</b>
                    <a href="javascript:void(0);" wire:click.prevent="return_to_posts"
                        class="btn btn-outline-secondary">Posts</a>
                </div>

                <div class="card-body">

                    <form wire:submit.prevent="update" enctype="multipart/form-data">

                        {{-- Post Title --}}
                        <div class="form-group mb-3">
                            <label for="title" class="mb-2">Title</label>
                            <input id="title" class="form-control" type="text" name="title" wire:model="title">
                            @error('title')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Post Category --}}
                        <div class="form-group mb-3">
                            <label for="category" class="mb-2">Category</label>
                            <select id="category" class="form-control" name="category" wire:model="category">
                                <option>Choose One Category</option>
                                @foreach ($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category') == $cat->id ? 'selected' : ''}}>
                                        {{ $cat->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Body --}}
                        <div class="form-group mb-3">
                            <label for="body" class="mb-2">Body</label>
                            <textarea id="body" class="form-control" name="body" rows="4" wire:model="body"></textarea>
                            @error('body')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Image --}}
                        @if ($this->image_original != '')
                            <div class="form-group mb-3">
                                <img src="{{ asset('assets/images/' . $this->image_original) }}" width="100px" height="100px"
                                    alt="{{ $this->title }}" />
                            </div>
                        @endif
                        <div class="form-group mb-3">
                            <label for="image" class="mb-2">Image</label>
                            <input id="image" class="form-control" type="file" name="image" wire:model="image">
                            @error('image')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <div class="text-center">
                            <button class="btn btn-outline-secondary col-3">Update</button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>
