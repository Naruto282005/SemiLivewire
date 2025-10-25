<div>
    <h2 class="text-2xl font-bold mb-4">Posts</h2>

    {{-- SECTION 1: CREATE FORM --}}
    @if ($showCreateForm)
        {{-- We load the CreatePost component here --}}
        <livewire:create-post @if ($showCreateForm) wire:key="create-post-form" @endif />
        <button wire:click="$set('showCreateForm', false)" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded mt-4">
            Cancel Create
        </button>
    @else
        <button wire:click="$set('showCreateForm', true)" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded mb-4">
            NEW POST +
        </button>
    @endif

    {{-- SECTION 2: POSTS TABLE --}}
    <div class="overflow-x-auto mt-6">
        <table class="min-w-full bg-white border border-gray-200">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">ID</th>
                    <th class="py-2 px-4 border-b">Title</th>
                    <th class="py-2 px-4 border-b">Content</th>
                    <th class="py-2 px-4 border-b">Author</th>
                    <th class="py-2 px-4 border-b">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td class="py-2 px-4 border-b">{{ $post->id }}</td>
                        <td class="py-2 px-4 border-b">{{ $post->title }}</td>
                        <td class="py-2 px-4 border-b">{{ Str::limit($post->content, 50) }}</td>
                        <td class="py-2 px-4 border-b">{{ $post->author }}</td>
                        <td class="py-2 px-4 border-b">
                            {{-- Edit button --}}
                            <button wire:click="edit({{ $post->id }})" class="text-blue-600 hover:text-blue-900 mr-2">Edit</button>
                            
                            {{-- Delete button with confirmation --}}
                            <button 
                                wire:click="delete({{ $post->id }})" 
                                wire:confirm="Are you sure you want to delete this post?" 
                                class="text-red-600 hover:text-red-900">
                                Delete
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-4 px-4 border-b text-center text-gray-500">No posts yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>


    {{-- SECTION 3: EDIT MODAL --}}
    @if ($editingPostId)
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 overflow-y-auto h-full w-full" id="edit-modal-backdrop"></div>
        
        <div class="fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-white p-8 rounded-lg shadow-lg z-50 w-1/2">
            <h3 class="text-xl font-bold mb-4">Edit Post</h3>

            <form wire:submit.prevent="update">
                <div class="mb-4">
                    <label for="editingTitle" class="block text-gray-700 text-sm font-bold mb-2">Title:</label>
                    <input type="text" id="editingTitle" wire:model.debounce.500ms="editingTitle" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('editingTitle') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="editingContent" class="block text-gray-700 text-sm font-bold mb-2">Content:</label>
                    <textarea id="editingContent" wire:model.debounce.500ms="editingContent" rows="5" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
                    @error('editingContent') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label for="editingAuthor" class="block text-gray-700 text-sm font-bold mb-2">Author:</label>
                    <input type="text" id="editingAuthor" wire:model.debounce.500ms="editingAuthor" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                    @error('editingAuthor') <span class="text-red-500 text-xs italic">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-between">
                    <button type="button" wire:click="cancelEdit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Cancel
                    </button>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    @endif
</div>