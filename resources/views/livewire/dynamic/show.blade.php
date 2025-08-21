<div>

    @if($showPage && $post && !$showCreateForm && !$showEditForm)

        <div class="row">

            @if ($post['image'])
                <div class="col-12 text-center">
                    {{-- class="col-4 img-fluid" style="max-width: 50%" --}}
                    <img src="{{ asset('assets/images/' . $post['image']) }}" alt="{{ $post['title'] }}" />
                </div>
            @endif

            <div class="col-12 justify-content-center pt-5">
                <h3>{{ $post['title'] }}</h3>
                <small>{{ $post['category']['name'] ?? '-' }} || By: {{ $post['user']['name'] ?? '-' }}</small>
                <p class="pt-4">{!! $post['body'] !!}</p>
            </div>

        </div>

    @endif

</div>