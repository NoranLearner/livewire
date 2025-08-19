<div class="container">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <b>Posts</b>
                    <a href="javascript:void(0);" wire:click.prevent="create_post"
                        class="btn btn-outline-success">New
                        Post</a>
                    {{-- <a href="{{ route('posts.create_livewire') }}" wire:navigate class="btn btn-outline-success">New
                        Post</a> --}}
                </div>

                <div class="card-body">

                    {{-- @if (session()->has('message'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert" id="alert-session">
                        <strong>{{ session('message') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @elseif (session()->has('message_error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert" id="alert-session">
                        <strong>{{ session('message_error') }}</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    @endif --}}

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
                                            @if ($post->image !== '')
                                                <img src="{{ asset('assets/images/' . $post->image) }}" width="100px"
                                                    height="100px" alt="{{ $post->title }}" />
                                            @endif
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);"
                                                wire:click.prevent="show_post({{ $post->id }})">{{ $post->title }}</a>
                                            {{-- <a href="{{ route('posts.show_livewire', $post->id) }}" wire:navigate>{{
                                                $post->title }}</a> --}}
                                        </td>
                                        <td>
                                            {{ $post->user->name }}
                                        </td>
                                        <td>
                                            {{ $post->category->name }}
                                        </td>
                                        <td>
                                            <a href="javascript:void(0);" wire:click.prevent="edit_post({{ $post->id }})"
                                                class="btn btn-outline-primary">Edit</a>
                                            {{-- <a href="{{ route('posts.edit_livewire', $post->id) }}" wire:navigate
                                                class="btn btn-outline-primary">Edit</a> --}}
                                            <a href="javascript:void(0);" wire:click.prevent="delete_post({{ $post->id }})"
                                                class="btn btn-outline-danger"
                                                onclick="confirm('Are you sure?'); return false;">
                                                Delete
                                            </a>
                                            {{-- <a href="{{ route('posts.delete_livewire', $post->id) }}"
                                                class="btn btn-outline-danger"
                                                onclick="confirm('Are you sure?'); return false;">
                                                Delete
                                            </a> --}}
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
