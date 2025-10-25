<?php

namespace App\Http\Livewire;

use App\Models\Post;
use Livewire\Component;

class PostsIndex extends Component
{
    public $showCreateForm = false;

    // Properties to hold data for the post being edited
    public $editingPostId = null;
    public $editingTitle;
    public $editingContent;
    public $editingAuthor;

    // Validation rules for editing
    protected $rules = [
        'editingTitle' => 'required|min:6',
        'editingContent' => 'required',
        'editingAuthor' => 'required|min:3',
    ];

    // Listen for the 'postCreated' event from the CreatePost component
    protected $listeners = ['postCreated' => 'refreshPosts'];

    // This runs when the 'postCreated' event is emitted
    public function refreshPosts()
    {
        $this->showCreateForm = false; // Hide the create form
    }

    // This hook runs when $showCreateForm is updated.
    public function updatedShowCreateForm($value)
    {
        if ($value) {
            $this->cancelEdit(); // Close edit modal if create form is opened
        }
    }

    // This method is called when the "Edit" button is clicked.
    public function edit($postId)
    {
        $post = Post::findOrFail($postId);
        
        // Set the properties to pre-fill the edit form
        $this->editingPostId = $post->id;
        $this->editingTitle = $post->title;
        $this->editingContent = $post->content;
        $this->editingAuthor = $post->author;

        // Hide the create form if it's open
        $this->showCreateForm = false;
    }

    // This method is called to reset the edit form.
    public function cancelEdit()
    {
        $this->reset([
            'editingPostId', 
            'editingTitle', 
            'editingContent', 
            'editingAuthor'
        ]);
    }

    // This method is called when the "Save" button in the edit modal is clicked.
    public function update()
    {
        // We validate using the rules, but only for the 'editing...' properties
        $this->validate([
            'editingTitle' => 'required|min:6',
            'editingContent' => 'required',
            'editingAuthor' => 'required|min:3',
        ]);

        $post = Post::findOrFail($this->editingPostId);
        $post->update([
            'title' => $this->editingTitle,
            'content' => $this->editingContent,
            'author' => $this->editingAuthor,
        ]);

        $this->cancelEdit(); // Close the modal
    }

    // This method is called when the "Delete" button is clicked.
    public function delete($postId)
    {
        $post = Post::findOrFail($postId);
        $post->delete();
    }

    public function render()
    {
        return view('livewire.posts-index', [
            'posts' => Post::latest()->get(),
        ]);
    }
}