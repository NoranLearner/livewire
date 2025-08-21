<?php

namespace App\Livewire\Dynamic;

use Livewire\Component;
use App\Models\Post;
use App\Models\Category;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\Attributes\On;

class Edit extends Component
{
    use WithFileUploads;

    public $showCreateForm;
    public $showEditForm;
    public $showPage;

    public $post_id;
    public $post;
    public $title;
    public $category;
    public $body;
    public $image;
    public $image_original;

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'required|exists:categories,id',
        'body' => 'required|string',
        'image' => 'nullable|image|max:2048',
    ];

    public function render()
    {
        $categories = Category::all();
        return view('livewire.dynamic.edit', compact('categories'));
    }

    #[On('editPost')]
    public function fillForm($id)
    {
        $post = Post::findOrFail($id);
        $this->post_id = $post->id;
        $this->title = $post->title;
        $this->category = $post->category_id;
        $this->body = $post->body;
        $this->image = $post->image;
        $this->image_original = $post->image;
        $this->showEditForm = true;
    }

    #[On('hideEditForm')]
    public function hideForm()
    {
        $this->showEditForm = false;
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

            if ($this->image) {

                $oldImage = $post->image;

                $imagePath = public_path('assets/images/' . $oldImage);

                if ($this->image && $oldImage && file_exists(public_path('assets/images/' . $oldImage))) {
                    unlink($imagePath);
                }

                $image = $this->image;

                $fileName = Str::slug($this->title) . '-' . time() . '.' . $image->getClientOriginalExtension();
                $path = public_path('assets/images/' . $fileName);

                // استخدام v3
                $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
                $manager->read($image->getRealPath())->save($path, quality: 100);

                $data['image'] = $fileName;
            }

            $post->update($data);

            $this->reset(['title', 'category', 'body', 'image']);

            $this->showEditForm = false;

            // ابعتي إشعار للكومبوننت Posts إنه خلص تحديث
            $this->dispatch('postUpdated');

        } else {
            $this->dispatch('postNotUpdated');
        }

    }

}
