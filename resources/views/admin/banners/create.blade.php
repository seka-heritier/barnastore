@extends('layouts.admin')
@section('title', 'Add Banner - Admin')
@section('header', 'Create Banner')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl p-6 shadow">
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title') }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Image *</label>
                <input type="file" name="image" accept="image/*" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                @error('image')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Link URL</label>
                <input type="url" name="link" value="{{ old('link') }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500" placeholder="https://...">
            </div>
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition"><i class="fas fa-save mr-2"></i>Save Banner</button>
                <a href="{{ route('admin.banners.index') }}" class="border px-6 py-2 rounded-lg hover:bg-gray-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
