@extends('layouts.app')
@section('title', 'Shop - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex flex-col md:flex-row gap-8">
        <div class="w-full md:w-64 flex-shrink-0">
            <form action="{{ route('shop') }}" method="GET" class="bg-white rounded-xl p-6 shadow space-y-6">
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Search</h3>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search products..." class="w-full border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Category</h3>
                    <select name="category" class="w-full border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" {{ request('category') == $category->slug ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Type</h3>
                    <select name="type" class="w-full border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                        <option value="">All Types</option>
                        <option value="clothes" {{ request('type') == 'clothes' ? 'selected' : '' }}>Clothes</option>
                        <option value="shoes" {{ request('type') == 'shoes' ? 'selected' : '' }}>Shoes</option>
                    </select>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Price Range</h3>
                    <div class="flex gap-2">
                        <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min" class="w-1/2 border rounded-lg px-3 py-2 text-sm">
                        <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max" class="w-1/2 border rounded-lg px-3 py-2 text-sm">
                    </div>
                </div>
                <div>
                    <h3 class="font-bold text-gray-800 mb-3">Sort By</h3>
                    <select name="sort" class="w-full border rounded-lg px-4 py-2 text-sm focus:ring-2 focus:ring-purple-500">
                        <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                        <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Name</option>
                    </select>
                </div>
                <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition">
                    <i class="fas fa-filter mr-2"></i>Apply Filters
                </button>
                <a href="{{ route('shop') }}" class="block text-center text-sm text-gray-500 hover:text-purple-600">Clear Filters</a>
            </form>
        </div>

        <div class="flex-1">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-2xl font-bold text-gray-800">Shop</h1>
                <span class="text-gray-500">{{ $products->total() }} products found</span>
            </div>
            @if($products->count())
                <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                    @foreach($products as $product)
                        @include('components.product-card', ['product' => $product])
                    @endforeach
                </div>
                <div class="mt-8">{{ $products->links() }}</div>
            @else
                <div class="bg-white rounded-xl p-12 text-center shadow">
                    <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
                    <p class="text-gray-500 text-lg">No products found matching your criteria.</p>
                    <a href="{{ route('shop') }}" class="text-purple-600 hover:text-purple-700 font-semibold mt-2 inline-block">Clear Filters</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
