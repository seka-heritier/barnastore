@extends('layouts.admin')

@section('title', 'Products - Admin')
@section('header', 'Products')

@section('content')
<div class="flex justify-between items-center mb-6">
    <div class="flex gap-2">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..."
                   class="border rounded-lg px-4 py-2 text-sm">
            <select name="category" class="border rounded-lg px-4 py-2 text-sm">
                <option value="">All Categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="type" class="border rounded-lg px-4 py-2 text-sm">
                <option value="">All Types</option>
                <option value="clothes" {{ request('type') == 'clothes' ? 'selected' : '' }}>Clothes</option>
                <option value="shoes" {{ request('type') == 'shoes' ? 'selected' : '' }}>Shoes</option>
            </select>
            <button class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700">Filter</button>
        </form>
    </div>
    <a href="{{ route('admin.products.create') }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
        <i class="fas fa-plus mr-2"></i>Add Product
    </a>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Image</th>
                <th class="px-4 py-3">Name</th>
                <th class="px-4 py-3">Category</th>
                <th class="px-4 py-3">Type</th>
                <th class="px-4 py-3">Price</th>
                <th class="px-4 py-3">Stock</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Featured</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="w-12 h-12 rounded object-cover">
                        @else
                            <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-semibold text-gray-800">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500 line-clamp-1">{{ Str::limit($product->description, 50) }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $product->category->name ?? '' }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold {{ $product->type == 'shoes' ? 'bg-blue-100 text-blue-700' : 'bg-pink-100 text-pink-700' }}">
                            {{ ucfirst($product->type) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        @if($product->sale_price)
                            <span class="text-red-500 font-bold">${{ number_format($product->sale_price, 2) }}</span>
                            <span class="text-gray-400 line-through text-xs ml-1">${{ number_format($product->price, 2) }}</span>
                        @else
                            <span class="font-bold">${{ number_format($product->price, 2) }}</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <span class="font-semibold {{ $product->stock <= 5 ? 'text-red-600' : 'text-gray-800' }}">{{ $product->stock }}</span>
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.products.toggle-active', $product->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="px-2 py-1 rounded text-xs font-semibold {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $product->is_active ? 'Active' : 'Inactive' }}
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <form action="{{ route('admin.products.toggle-featured', $product->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm {{ $product->is_featured ? 'text-yellow-500' : 'text-gray-300' }}">
                                <i class="fas fa-star"></i>
                            </button>
                        </form>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.products.edit', $product->id) }}" class="text-blue-600 hover:text-blue-700">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button class="text-red-600 hover:text-red-700"><i class="fas fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" class="px-4 py-12 text-center text-gray-400">
                        <i class="fas fa-box text-4xl mb-2"></i>
                        <p>No products found</p>
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">
    {{ $products->links() }}
</div>
@endsection
