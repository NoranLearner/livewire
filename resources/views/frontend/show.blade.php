@extends('layouts.app')

@section('content')

    <div class="container">

        <div class="row">
            <div class="col-12">

                <div class="card">

                    <div class="card-header d-flex justify-content-between">
                        <b>{{ $post->title }}</b>
                        <a href="{{ route('posts.index') }}" class="btn btn-outline-success">Posts</a>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            @if ($post->image !== '')
                                <div class="col-12 text-center">
                                    <img src="{{ asset('assets/images/' . $post->image) }}" alt="{{ $post->title }}"
                                        class="col-4 img-fluid" style="max-width: 100%" />
                                </div>
                            @endif

                            <div class="col-12 justify-content-center pt-5">
                                <h3>{{ $post->title }}</h3>
                                <small>{{ $post->category->name }} || By: {{ $post->user->name }}</small>
                                <p>{!! $post->body !!}</p>
                            </div>


                        </div>

                    </div>

                </div>

            </div>
        </div>

    </div>

@endsection
