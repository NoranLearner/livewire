@extends('layouts.app')

@section('content')

    <div class="container">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <b>Posts</b>
                        <a href="{{ route('posts.create') }}" class="btn btn-outline-success">New Post</a>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">

                            <table class="table table-hover table-bordered">

                                <thead>
                                    <tr>
                                        <th>Image</th>
                                        <th>Title</th>
                                        <th>Owner</th>
                                        <th>Category</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach ($posts as $post)
                                        <tr>
                                            <td class="text-center">
                                                <img src="{{ asset('assets/images/' . $post->image) }}" width="100px"
                                                    height="100px" alt="{{ $post->title }}" />
                                            </td>
                                            <td>
                                                <a href="{{ route('posts.show', $post->id) }}">{{ $post->title }}</a>
                                            </td>
                                            <td>
                                                {{ $post->user->name }}
                                            </td>
                                            <td>
                                                {{ $post->category->name }}
                                            </td>
                                            <td>
                                                <a href="{{ route('posts.edit', $post->id) }}"
                                                    class="btn btn-outline-primary">Edit</a>
                                                {{-- <a href="javascript:void(0)" class="btn btn-danger"
                                                    onclick="if(confirm('Are you sure?')){document.getElementByID('delete-{{ $post->id }}').submit();}else{return false;}">
                                                    Delete
                                                </a> --}}
                                                <form method="POST" action="{{ route('posts.destroy', $post->id) }}"
                                                    style="display: inline-block" id="delete-{{ $post->id }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="btn btn-outline-danger">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>

                            </table>

                        </div>

                        {{ $posts->links('pagination::bootstrap-5') }}

                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
