@extends('layouts.app')

@section('title', 'Moderation - Christgram')

@section('content')
<div class="max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Flagged Posts</h2>

    @forelse($flaggedPosts as $post)
        <div class="bg-white shadow-md rounded-lg p-6 mb-4 border-l-4 border-red-500">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-gray-300 text-gray-700 flex items-center justify-center mr-3">
                        {{ substr($post->user->name, 0, 1) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">{{ $post->user->name }}</p>
                        <p class="text-sm text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
                    </div>
                </div>

                <span class="bg-red-100 text-red-800 text-xs px-3 py-1 rounded-full">Flagged</span>
            </div>

            <p class="text-gray-800 mb-4">{{ $post->content }}</p>

            <div class="flex space-x-3">
                <form method="POST" action="{{ route('moderation.approve', $post->id) }}">
                    @csrf
                    <button type="submit" 
                            class="bg-green-500 text-white px-4 py-2 rounded-md hover:bg-green-600 transition">
                        Approve
                    </button>
                </form>

                <form method="POST" action="{{ route('moderation.reject', $post->id) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" 
                            onclick="return confirm('Reject and delete this post?')"
                            class="bg-red-500 text-white px-4 py-2 rounded-md hover:bg-red-600 transition">
                        Reject
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white shadow-md rounded-lg p-8 text-center">
            <svg class="w-16 h-16 text-green-500 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p class="text-gray-600">No flagged posts. Everything looks good!</p>
        </div>
    @endforelse

    {{ $flaggedPosts->links() }}
</div>
@endsection