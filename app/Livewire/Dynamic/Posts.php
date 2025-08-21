<?php

namespace App\Livewire\Dynamic;

use Livewire\Component;
use App\Models\Post;
use Livewire\WithPagination;
use Livewire\Attributes\On;

class Posts extends Component
{
    use WithPagination;

    private function flashMessage($type, $text)
    {
        session()->flash('message', [
            'type' => $type,
            'text' => $text
        ]);
        // $this->dispatch('messageAdded');

        // قفل أي فورم مفتوح
        $this->dispatch('hideCreateForm')->to('dynamic.create');
        $this->dispatch('hideEditForm')->to('dynamic.edit');
        $this->dispatch('hideShowPage')->to('dynamic.show');
    }

    public function render()
    {
        $posts = Post::with(['user', 'category'])->orderByDesc('id')->paginate(5);
        return view('livewire.dynamic.posts', [
            'posts' => $posts,
        ]);
    }

    public function create_post()
    {
        $this->dispatch('createPost')->to('dynamic.create');
        $this->dispatch('hideEditForm')->to('dynamic.edit');
        $this->dispatch('hideShowPage')->to('dynamic.show');
    }

    #[On('postCreated')]
    public function handlePostCreated()
    {
        $this->flashMessage('success', 'Post created successfully!');
    }

    public function edit_post($id)
    {
        $post = Post::where('id', $id)->whereUserId(auth()->id())->first();
        if ($post) {
            $this->dispatch('editPost', id: $post->id)->to('dynamic.edit');
            $this->dispatch('hideCreateForm')->to('dynamic.create');
            $this->dispatch('hideShowPage')->to('dynamic.show');
        } else {
            $this->flashMessage('danger', 'You can not update not yours!');
        }
    }

    #[On('postUpdated')]
    public function handlePostUpdated()
    {
        $this->flashMessage('success', 'Post updated successfully!');
    }
    #[On('postNotUpdated')]
    public function handlePostNotUpdated()
    {
        $this->flashMessage('danger', 'You can not update not yours!');
    }

    public function delete_post($id)
    {
        $post = Post::where('id', $id)->whereUserId(auth()->id())->first();
        if ($post) {
            if ($post->image) {
                $imagePath = public_path('assets/images/' . $post->image);
                if (file_exists($imagePath)) {
                    unlink($imagePath);
                }
            }
            $post->delete();
            $this->flashMessage('success', 'Post deleted successfully!');
        } else {
            $this->flashMessage('danger', 'You can not delete a post that is not yours!');
        }
    }

    public function show_post($id)
    {
        $post = Post::with(['user', 'category'])->find($id);

        if ($post) {
            // ابعت البوست لمكون تاني مسئول عن العرض
            $this->dispatch('showPost', post: $post)->to('dynamic.show');
            $this->dispatch('hideCreateForm')->to('dynamic.create');
            $this->dispatch('hideEditForm')->to('dynamic.edit');
        } else {
            $this->flashMessage('error', 'Post not found!');
        }
    }

}
