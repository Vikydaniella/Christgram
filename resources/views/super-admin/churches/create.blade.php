@extends('layouts.app')

@section('title', 'Create Church - Christgram')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white shadow-md rounded-lg p-8">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Create New Church</h2>
        
        <form method="POST" action="{{ route('churches.store') }}" enctype="multipart/form-data">
            @csrf
            
            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Church Name</label>
                <input type="text" 
                       name="name" 
                       id="name" 
                       value="{{ old('name') }}"
                       required
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('name')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="code" class="block text-sm font-medium text-gray-700 mb-2">Church Code</label>
                <input type="text" 
                       name="code" 
                       id="code" 
                       value="{{ old('code') }}"
                       required
                       placeholder="e.g. CH123"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('code')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label for="logo" class="block text-sm font-medium text-gray-700 mb-2">Church Logo</label>
                <input type="file" 
                       name="logo" 
                       id="logo" 
                       accept="image/*"
                       class="w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-2 focus:ring-primary focus:border-transparent">
                @error('logo')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="primary_color" class="block text-sm font-medium text-gray-700 mb-2">Primary Color</label>
                <input type="color" 
                       name="primary_color" 
                       id="primary_color" 
                       value="{{ old('primary_color', '#10b981') }}"
                       class="h-10 w-20 border border-gray-300 rounded-md cursor-pointer">
                <p class="text-sm text-gray-500 mt-1">Choose the church's brand color</p>
                @error('primary_color')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" 
                    class="w-full bg-primary text-white py-2 rounded-md hover:bg-primary-dark transition">
                Create Church
            </button>
        </form>
    </div>
</div>
@endsection