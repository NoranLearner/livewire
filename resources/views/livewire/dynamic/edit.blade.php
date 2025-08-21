<div>
    @if ($showEditForm && !$showCreateForm && !$showPage)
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

            {{-- Old Image --}}
            @if ($image_original)
                <div class="form-group mb-3">
                    <p>Current Image:</p>
                    <img src="{{ asset('assets/images/' . $image_original) }}" width="100px" height="100px"
                        alt="{{ $title }}" />
                </div>
            @endif
            {{-- New Image --}}
            <div class="form-group mb-3">
                <label for="image" class="mb-2">Upload New Image</label>
                <input id="image" class="form-control" type="file" wire:model="image">
                @error('image')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
                @if ($image && $image != $image_original)
                    <div class="mt-3">
                        <p>New Image Preview:</p>
                        <img src="{{ $image->temporaryUrl() }}" width="100px" height="100px" alt="Preview" />
                    </div>
                @endif
            </div>

            {{-- Submit --}}
            <div class="text-center">
                <button class="btn btn-outline-secondary col-3 mb-5">Update</button>
            </div>

        </form>
    @endif
</div>
