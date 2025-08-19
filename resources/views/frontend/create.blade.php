@extends('layouts.app')

@section('content')

    <div class="container">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <b>Create New Post</b>
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-success">Posts</a>
                    </div>

                    <div class="card-body">

                        <form method="post" action="{{ route('posts.store') }}" enctype="multipart/form-data">
                            @csrf

                            {{-- Post Title --}}
                            <div class="form-group mb-3">
                                <label for="title" class="mb-2">Title</label>
                                <input id="title" class="form-control" type="text" name="title" value="{{ old('title') }}">
                                @error('title')
                                    <span class="text-center">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Post Category --}}
                            <div class="form-group mb-3">
                                <label for="category" class="mb-2">Category</label>
                                <select id="category" class="form-control" name="category">
                                    <option>Choose One Category</option>
                                    @foreach ($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ old('category') == $cat->id ? 'selected' : ''}}>
                                            {{ $cat->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('category')
                                    <span class="text-center">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Body --}}
                            <div class="form-group mb-3">
                                <label for="body" class="mb-2">Body</label>
                                <textarea id="body" class="form-control" name="body" rows="4">{{ old('body') }}</textarea>
                                @error('body')
                                    <span class="text-center">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Image --}}
                            <div class="form-group mb-3">
                                <label for="image" class="mb-2">Image</label>
                                <input id="image" class="form-control" type="file" name="image">
                                @error('image')
                                    <span class="text-center">{{ $message }}</span>
                                @enderror
                            </div>

                            {{-- Submit --}}
                            <div class="text-center">
                                <button class="btn btn-outline-secondary col-3">Add</button>
                            </div>

                        </form>

                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
