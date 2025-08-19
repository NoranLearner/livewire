<?php

namespace App\Livewire;

use App\Models\Post;
use Livewire\Component;
use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\ImageManager;
use Intervention\Image\Laravel\Facades\Image;
use Livewire\WithFileUploads;

class CreatePost extends Component
{
    use WithFileUploads;

    public $title;
    public $category;
    public $body;
    public $image;

    protected $rules = [
        'title' => 'required|string|max:255',
        'category' => 'required',
        'body' => 'required|string',
        'image' => 'nullable|image|max:2045',
    ];

    public function render()
    {
        $categories = Category::all();
        return view('livewire.create-post', [
            'categories' => $categories,
        ]);
    }

    public function return_to_posts()
    {
        return redirect()->to('/livewire/posts');
    }

    public function save()
    {

        // $this->validate([
        //     'title' => 'required|string|max:255',
        //     'category' => 'required',
        //     'body' => 'required|string',
        //     'image' => 'nullable|image|max:2045',
        // ]);
        $this->validate();

        $data['user_id'] = Auth::user()->id;
        $data['title'] = $this->title;
        $data['category_id'] = $this->category;
        $data['body'] = $this->body;

        if ($this->image !== '') {
            $image = $this->image;
            $fileName = Str::slug($this->title) . '.' . $image->getClientOriginalExtension();
            $path = public_path('assets/images/' . $fileName);

            // استخدام v3
            $manager = new ImageManager(\Intervention\Image\Drivers\Gd\Driver::class);
            $manager->read($image->getRealPath())->save($path, quality: 100);

            $data['image'] = $fileName;
        }

        Post::create($data);

        $this->resetInputs();

        session()->flash('message', 'Post Created Successfully');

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
