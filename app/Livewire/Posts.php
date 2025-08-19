<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use Livewire\WithPagination;

class Posts extends Component
{
    use WithPagination;

    public function render()
    {
        $posts = Post::with(['user', 'category'])->orderByDesc('id')->paginate(5);
        return view('livewire.posts', [
            'posts' => $posts,
        ]);
    }

    public function create_post()
    {
        return redirect()->to('/livewire/posts/create');
    }

    public function edit_post($id)
    {
        $post = Post::where('id', $id)->whereUserId(auth()->id())->first();
        if ($post) {
            // return redirect()->to('/livewire/post/' . $id . '/edit');
            return redirect()->route('posts.edit_livewire', $id);
        }
        session()->flash('message', 'You can not update not yours');
        // return redirect()->to('/livewire/posts');
        return redirect()->route('posts.index_livewire');
    }

    public function delete_post($id)
    {
        $post = Post::where('id', $id)->whereUserId(auth()->id())->first();

        if ($post) {

            if ($post->image !== '') {

                $imagePath = public_path('assets/images/' . $post->image);

                if ($post->image && file_exists($imagePath)) {
                    unlink($imagePath);
                }

            }

            $post->delete();

            session()->flash('message', 'Post deleted Successfully');

            return redirect()->route('posts.index_livewire');

        }

        session()->flash('message', 'You can not delete not yours');

        return redirect()->route('posts.index_livewire');
    }

    public function show_post($id)
    {
        $post = Post::where('id', $id)->whereUserId(auth()->id())->first();
        if ($post) {
            // return redirect()->to('/livewire/post/' . $id . '/edit');
            return redirect()->route('posts.show_livewire', $id);
        }
        session()->flash('message', 'You can not show not yours');
        // return redirect()->to('/livewire/posts');
        return redirect()->route('posts.index_livewire');
    }

}
