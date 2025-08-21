<div class="container">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <b>Posts</b>
                    <a href="javascript:void(0);" wire:click.prevent="create_post" class="btn btn-outline-success">New
                        Post</a>
                </div>

                <div class="card-body">

                    {{-- Flash messages --}}
                    {{-- @if (session()->has('message'))
                    <div id="auto-hide-message" class="alert
                                    @if(session('message.type') === 'success') alert-success
                                    @elseif(session('message.type') === 'error') alert-danger
                                    @endif
                                    alert-dismissible fade show" role="alert">
                        {{ session('message.text') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                    <script>
                        setTimeout(() => {
                            let el = document.getElementById('auto-hide-message');
                            if (el) {
                                el.style.display = 'none';
                            }
                        }, 3000);
                    </script>
                    @endif --}}
                    @if (session('message'))
                        {{-- style="transition: opacity 0.5s;" --}}
                        <div class="alert alert-{{ session('message.type') }} alert-dismissible fade show" role="alert"
                            id="flash-message">
                            <strong>{{ session('message.text') }}</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                        {{--
                        <script>
                            setTimeout(() => {
                                let el = document.getElementById('flash-message');
                                if (el) {
                                    el.style.opacity = '0';
                                    setTimeout(() => el.remove(), 500);
                                }
                            }, 3000); // 3 ثواني و الرسالة تختفي
                        </script> --}}
                        {{--
                        <script>
                            Livewire.on('messageAdded', () => {
                                setTimeout(() => {
                                    let el = document.getElementById('flash-message');
                                    if (el) {
                                        el.style.opacity = '0';
                                        setTimeout(() => el.remove(), 500);
                                    }
                                }, 3000);
                            });
                        </script> --}}
                    @endif

                    {{-- Create & Edit Forms --}}

                    @livewire('dynamic.create')

                    @livewire('dynamic.edit')

                    @livewire('dynamic.show')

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
                                            {{-- wire:click.prevent="delete_post({{ $post->id }})" onclick="confirm('Are you
                                            sure?'); return false;" --}}
                                            <a href="javascript:void(0);" class="btn btn-outline-danger"
                                                onclick="if (confirm('Are you sure?')) { @this.delete_post({{ $post->id }}) }">
                                                Delete
                                            </a>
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