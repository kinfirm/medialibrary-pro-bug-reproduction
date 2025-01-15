<?php

namespace App\Livewire;

use App\Models\Post;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithFileUploads;

class AlternativePostForm extends Component
{
    use WithFileUploads;

    #[Locked]
    public Post $post;

    public $media;

    public function update(): void
    {
        $this->post->addMedia($this->media)
            ->toMediaCollection('image');

        $this->redirectRoute('posts.index');
    }

    public function render(): View
    {
        return view('livewire.alternative-post-form');
    }
}
