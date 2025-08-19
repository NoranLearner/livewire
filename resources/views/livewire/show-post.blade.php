<div class="container">

    <div class="row">
        <div class="col-12">

            <div class="card">

                <div class="card-header d-flex justify-content-between">
                    <b>{{ $post->title }}</b>
                    {{-- <a href="javascript:void(0);" wire:click.prevent="return_to_posts"
                        class="btn btn-outline-secondary">Posts</a> --}}
                    <a href="{{ route('posts.index_livewire') }}" wire:navigate class="text-gray-600 underline">← Back</a>
                </div>

                <div class="card-body">

                    <div class="row">

                        @if ($this->image !== '')
                            <div class="col-12 text-center">
                                <img src="{{ asset('assets/images/' . $this->image) }}" alt="{{ $this->title }}"
                                    class="col-4 img-fluid" style="max-width: 100%" />
                            </div>
                        @endif

                        <div class="col-12 justify-content-center pt-5">
                            <h3>{{ $this->title }}</h3>
                            <small>{{ $this->category}} || By: {{ $this->user }}</small>
                            <p class="pt-4">{!! $this->body !!}</p>
                        </div>


                    </div>

                </div>

            </div>

        </div>
    </div>

</div>
