@extends('layouts.admin')
@section('title', 'Edit Banner - Admin')
@section('header', 'Edit Banner')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl p-6 shadow">
        <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Title *</label>
                <input type="text" name="title" value="{{ old('title', $banner->title) }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                @error('title')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Subtitle</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Current Image</label>
                @if($banner->image)
                    <img src="{{ asset('storage/' . $banner->image) }}" class="w-40 h-24 object-cover rounded mb-2">
                @endif
                <input type="file" name="image" accept="image/*" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                <p class="text-xs text-gray-400 mt-1">Leave empty to keep current image</p>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Link URL</label>
                <input type="url" name="link" value="{{ old('link', $banner->link) }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
            </div>
            <div class="mb-6">
                <label class="flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ old('is_active', $banner->is_active) ? 'checked' : '' }} class="rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                    <span class="ml-2 text-sm text-gray-700">Active</span>
                </label>
            </div>
            <div class="flex gap-3">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition"><i class="fas fa-save mr-2"></i>Update Banner</button>
                <a href="{{ route('admin.banners.index') }}" class="border px-6 py-2 rounded-lg hover:bg-gray-50 transition">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
