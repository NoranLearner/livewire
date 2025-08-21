<?php

namespace App\Livewire\Dynamic;

use Livewire\Component;
// use App\Models\Post;
// use App\Models\Category;
// use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class Show extends Component
{
    public $showCreateForm;
    public $showEditForm;
    public $showPage;
    public $post;
    // public $post_id;
    // public $post;
    // public $title;
    // public $category;
    // public $user;
    // public $body;
    // public $image;

    public function render()
    {
        return view('livewire.dynamic.show');
    }

    #[On('showPost')]
    public function fillData($post)
    {
        $this->post = $post;
        $this->showPage = true;
    }

    #[On('hideShowPage')]
    public function hideForm()
    {
        $this->showPage = false;
    }

}
