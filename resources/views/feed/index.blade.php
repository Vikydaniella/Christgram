@extends('layouts.app')

@section('title', 'Feed - Christgram')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    
    <!-- Main Feed -->
    <div class="lg:col-span-2">
        
        <!-- Create Post -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <form method="POST" action="{{ route('posts.store') }}">
                @csrf
                <textarea name="content" 
                          rows="3" 
                          placeholder="Share something with your community..."
                          class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent mb-3"
                          required></textarea>
                
                @if(auth()->user()->isAdmin())
                    <label class="flex items-center mb-3">
                        <input type="checkbox" name="posted_as_church" value="1" class="mr-2">
                        <span class="text-sm text-gray-700">Post as {{ auth()->user()->church->name }}</span>
                    </label>
                @endif

                <button type="submit" 
                        class="bg-primary text-white px-6 py-2 rounded-md hover:bg-primary-dark transition">
                    Post
                </button>
            </form>
        </div>

        <!-- Posts -->
        @forelse($posts as $post)
            <div class="bg-white shadow-md rounded-lg p-6 mb-4">
                <div class="flex items-start justify-between mb-4">
                    <div class="flex items-center">
                        @if($post->posted_as_church && $post->church->logo)
                            <img src="{{ asset('storage/' . $post->church->logo) }}" 
                                 alt="{{ $post->church->name }}" 
                                 class="h-10 w-10 rounded-full object-cover mr-3">
                        @else
                            <div class="h-10 w-10 rounded-full bg-primary text-white flex items-center justify-center mr-3">
                                {{ substr($post->user->name, 0, 1) }}
                            </div>
                        @endif
                        <div>
                            <p class="font-semibold text-gray-800">
                                {{ $post->posted_as_church ? $post->church->name : $post->user->name }}
                            </p>
                            <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                        </div>
                    </div>

                    @if($post->user_id === auth()->id() || auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('posts.destroy', $post->id) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    onclick="return confirm('Delete this post?')"
                                    class="text-red-500 hover:text-red-700">
                                Delete
                            </button>
                        </form>
                    @endif
                </div>

                <p class="text-gray-800 mb-4">{{ $post->content }}</p>

                <div class="flex items-center space-x-6 border-t pt-3">
                    <form method="POST" action="{{ route('posts.like', $post->id) }}">
                        @csrf
                        <button type="submit" class="flex items-center space-x-1 text-gray-600 hover:text-primary transition">
                            <svg class="w-5 h-5" fill="{{ $post->isLikedBy(auth()->id()) ? 'currentColor' : 'none' }}" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path>
                            </svg>
                            <span>{{ $post->likes_count }}</span>
                        </button>
                    </form>

                    <a href="{{ route('posts.show', $post->id) }}" class="flex items-center space-x-1 text-gray-600 hover:text-primary transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                        <span>{{ $post->comments_count }}</span>
                    </a>
                </div>
            </div>
        @empty
            <div class="bg-white shadow-md rounded-lg p-8 text-center text-gray-500">
                No posts yet. Be the first to share!
            </div>
        @endforelse

        {{ $posts->links() }}
    </div>

    <!-- Sidebar -->
    <div class="lg:col-span-1">
        
        <!-- Announcements -->
        <div class="bg-white shadow-md rounded-lg p-6 mb-6">
            <h3 class="font-bold text-gray-800 mb-4">Announcements</h3>
            @forelse($announcements as $announcement)
                <div class="mb-4 pb-4 border-b last:border-b-0">
                    <h4 class="font-semibold text-gray-800">{{ $announcement->title }}</h4>
                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($announcement->body, 100) }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ $announcement->created_at->diffForHumans() }}</p>
                </div>
            @empty
                <p class="text-gray-500 text-sm">No announcements</p>
            @endforelse
        </div>

        <!-- Church Info -->
        <div class="bg-white shadow-md rounded-lg p-6">
            <h3 class="font-bold text-gray-800 mb-4">Church Info</h3>
            @if(auth()->user()->church->logo)
                <img src="{{ asset('storage/' . auth()->user()->church->logo) }}" 
                     alt="{{ auth()->user()->church->name }}" 
                     class="w-full h-32 object-cover rounded-md mb-4">
            @endif
            <p class="font-semibold text-gray-800">{{ auth()->user()->church->name }}</p>
            <p class="text-sm text-gray-600 mt-1">Code: {{ auth()->user()->church->code }}</p>
            <p class="text-sm text-gray-600">{{ $membersCount }} members</p>
        </div>
    </div>

</div>
@endsection