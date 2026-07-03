@extends('layouts.admin')
@section('title', 'Banners - Admin')
@section('header', 'Banners')

@section('content')
<div class="flex justify-between items-center mb-6">
    <p class="text-gray-500">{{ $banners->total() }} banners</p>
    <a href="{{ route('admin.banners.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
        <i class="fas fa-plus mr-2"></i>Add Banner
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-6 py-3 text-gray-500 font-medium">Image</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Title</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Status</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($banners as $banner)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        @if($banner->image)
                            <img src="{{ asset('storage/' . $banner->image) }}" class="w-20 h-12 object-cover rounded">
                        @else
                            <div class="w-20 h-12 bg-gray-200 rounded flex items-center justify-center"><i class="fas fa-image text-gray-400"></i></div>
                        @endif
                    </td>
                    <td class="px-6 py-4 font-medium text-gray-800">{{ $banner->title }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold {{ $banner->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $banner->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.banners.edit', $banner) }}" class="text-purple-600 hover:text-purple-700 mr-3"><i class="fas fa-edit"></i></a>
                        <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST" class="inline" onsubmit="return confirm('Delete this banner?')">
                            @csrf @method('DELETE')
                            <button class="text-red-500 hover:text-red-600"><i class="fas fa-trash"></i></button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-12 text-center text-gray-400">No banners yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
<div class="mt-4">{{ $banners->links() }}</div>
@endsection
