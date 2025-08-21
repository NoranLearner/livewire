<?php

namespace App\Livewire\Dynamic;

use Livewire\Component;
use App\Models\Category;
use App\Models\Post;
use Livewire\WithFileUploads;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\Attributes\On;

class Create extends Component
{
    use WithFileUploads;

    public $showCreateForm;
    public $showEditForm;
    public $showPage;

    public $title;
    public $category;
    public $body;
    public $image;

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'required|exists:categories,id',
        'body' => 'required|string',
        'image' => 'nullable|image|max:2048',
    ];

    public function render()
    {
        $categories = Category::all();
        // return view('livewire.dynamic.create', [
        //     'categories' => $categories,
        // ]);
        return view('livewire.dynamic.create', compact('categories'));
    }

    #[On('createPost')]
    public function fillForm()
    {
        $this->showCreateForm = true;
    }

    #[On('hideCreateForm')]
    public function hideForm()
    {
        $this->showCreateForm = false;
    }

    public function save()
    {

        $this->validate();

        $data['user_id'] = Auth::user()->id;
        // $data['user_id'] = Auth::id();
        $data['title'] = $this->title;
        $data['category_id'] = $this->category;
        $data['body'] = $this->body;

        if ($this->image) {
            $image = $this->image;
            $fileName = Str::slug($this->title) . '-' . time() . '.' . $image->getClientOriginalExtension();
            $path = public_path('assets/images/' . $fileName);

            // استخدام v3
            $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
            $manager->read($image->getRealPath())->save($path, quality: 100);

            $data['image'] = $fileName;
        }

        Post::create($data);

        $this->reset(['title', 'category', 'body', 'image']);

        $this->showCreateForm = false;

        // $this->dispatch('postCreated')->to('dynamic.posts');
        $this->dispatch('postCreated');

    }

}
