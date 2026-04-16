@extends('layouts.app')

@section('title', 'Announcements - Christgram')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Announcements</h2>
        <button onclick="document.getElementById('createModal').classList.remove('hidden')"
                class="bg-primary text-white px-4 py-2 rounded-md hover:bg-primary-dark transition">
            Create Announcement
        </button>
    </div>

    @forelse($announcements as $announcement)
        <div class="bg-white shadow-md rounded-lg p-6 mb-4">
            <div class="flex justify-between items-start mb-2">
                <h3 class="text-lg font-bold text-gray-800">{{ $announcement->title }}</h3>
                <form method="POST" action="{{ route('announcements.destroy', $announcement->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Delete this announcement?')"
                            class="text-red-500 hover:text-red-700">
                        Delete
                    </button>
                </form>
            </div>
            <p class="text-gray-600 mb-2">{{ $announcement->body }}</p>
            <p class="text-sm text-gray-400">{{ $announcement->created_at->format('M d, Y') }}</p>
        </div>
    @empty
        <div class="bg-white shadow-md rounded-lg p-8 text-center text-gray-500">
            No announcements yet
        </div>
    @endforelse

    {{ $announcements->links() }}
</div>

<!-- Create Modal -->
<div id="createModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white rounded-lg p-8 max-w-md w-full mx-4">
        <h3 class="text-xl font-bold text-gray-800 mb-4">Create Announcement</h3>
        
        <form method="POST" action="{{ route('announcements.store') }}">
            @csrf
            
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent">
            </div>

            <div class="mb-6">
                <label for="body" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
                <textarea name="body" 
                          id="body" 
                          rows="4" 
                          required
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent"></textarea>
            </div>

            <div class="flex space-x-3">
                <button type="submit" 
                        class="flex-1 bg-primary text-white py-2 rounded-md hover:bg-primary-dark transition">
                    Create
                </button>
                <button type="button" 
                        onclick="document.getElementById('createModal').classList.add('hidden')"
                        class="flex-1 bg-gray-200 text-gray-700 py-2 rounded-md hover:bg-gray-300 transition">
                    Cancel
                </button>
            </div>
        </form>
    </div>
</div>
@endsection