<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\WithFileUploads;

class EditPost extends Component
{
    use WithFileUploads;

    public $post_id;
    public $post;
    public $title;
    public $category;
    public $body;
    public $image;
    public $image_original;

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'required',
        'body' => 'required|string',
        'image' => 'nullable|image|max:2045',
    ];

    public function mount()
    {
        $this->post_id = request()->post_id;
        $this->post = Post::whereId($this->post_id)->whereUserId(auth()->id())->first();
        $this->title = $this->post->title;
        $this->body = $this->post->body;
        $this->category = $this->post->category_id;
        $this->image = $this->post->image;
        $this->image_original = $this->post->image;
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.edit-post', [
            'categories' => $categories,
            'post' => $this->post,
        ]);
    }

    public function return_to_posts()
    {
        return redirect()->to('/livewire/posts');
    }

    public function update()
    {

        $post = Post::whereId($this->post_id)->whereUserId(auth()->id())->first();

        if ($post) {

            $this->validate();

            // $data['user_id'] = Auth::user()->id;
            $data['title'] = $this->title;
            $data['category_id'] = $this->category;
            $data['body'] = $this->body;

            if ($this->image !== '') {

                $imagePath = public_path('assets/images/' . $this->image);

                if ($this->image && file_exists($imagePath)) {
                    unlink($imagePath);
                }

                $image = $this->image;
                $fileName = Str::slug($this->title) . '.' . $image->getClientOriginalExtension();
                $path = public_path('assets/images/' . $fileName);

                // استخدام v3
                $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
                $manager->read($image->getRealPath())->save($path, quality: 100);

                $data['image'] = $fileName;
            }

            $post->update($data);

            $this->resetInputs();

            session()->flash('message', 'Post updated Successfully');

            return redirect()->to('/livewire/posts');

        }

        session()->flash('message', 'You can not update not yours');

        return redirect()->to('/livewire/posts');

    }

    private function resetInputs()
    {
        $this->title = null;
        // OR
        // $this->title = '';
        $this->category = null;
        $this->body = null;
        $this->image = null;
    }
}
