<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;

class PostForm extends Component
{
    #[Locked]
    public Post $post;

    public $media = [];

    public function update(): void
    {
        $this->post->addFromMediaLibraryRequest($this->media)
            ->toMediaCollection('image');

        $this->redirectRoute('posts.index');
    }

    public function render(): View
    {
        return view('livewire.post-form');
    }
}
