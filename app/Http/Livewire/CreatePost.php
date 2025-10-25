<?php

namespace App\Http\Livewire;

use Livewire\Component;
use App\Models\Post;

class CreatePost extends Component
{
    public $title;
    public $content;
    public $author = 'Anonymous'; // Default author

    protected $rules = [
        'title' => 'required|min:6',
        'content' => 'required',
        'author' => 'required|min:3',
    ];

    public function submit()
    {
        $this->validate();

        Post::create([
            'title' => $this->title,
            'content' => $this->content,
            'author' => $this->author,
        ]);

        $this->reset(['title', 'content', 'author']); // Clear form fields
        $this->emit('postCreated'); // Notify PostsIndex that a post was created
    }

    public function cancel()
    {
        $this->reset(['title', 'content', 'author']); // Clear form fields
        $this->emit('postCreated'); // Use this to hide the form, treating it like a cancellation
    }

    public function render()
    {
        return view('livewire.create-post');
    }
}