@extends('layouts.app')
@section('title', 'BarnaStore - Home')

@section('content')
<section class="hero-gradient text-white py-20">
    <div class="max-w-7xl mx-auto px-4 text-center">
        <h1 class="text-5xl font-bold mb-4">New Season Collection</h1>
        <p class="text-xl mb-8 text-purple-100">Discover the latest trends in clothes and shoes</p>
        <a href="{{ route('shop') }}" class="bg-white text-purple-700 px-8 py-3 rounded-lg font-bold hover:bg-purple-100 transition inline-block">
            Shop Now <i class="fas fa-arrow-right ml-2"></i>
        </a>
    </div>
</section>

@if($categories->count())
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Shop by Category</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($categories as $category)
                <a href="{{ route('shop', ['category' => $category->slug]) }}" class="bg-white rounded-xl p-6 text-center shadow hover:shadow-lg transition card-hover">
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}" class="w-16 h-16 mx-auto mb-3 object-cover rounded-full">
                    @else
                        <div class="w-16 h-16 mx-auto mb-3 bg-purple-100 rounded-full flex items-center justify-center">
                            <i class="fas fa-tag text-2xl text-purple-600"></i>
                        </div>
                    @endif
                    <h3 class="font-semibold text-gray-800">{{ $category->name }}</h3>
                    <p class="text-sm text-gray-500">{{ $category->products_count }} products</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($featuredProducts->count())
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Featured Products</h2>
            <a href="{{ route('shop') }}" class="text-purple-600 hover:text-purple-700 font-semibold">View All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($featuredProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

@if($latestProducts->count())
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Latest Arrivals</h2>
            <a href="{{ route('shop') }}" class="text-purple-600 hover:text-purple-700 font-semibold">View All <i class="fas fa-arrow-right ml-1"></i></a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
            @foreach($latestProducts as $product)
                @include('components.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-shipping-fast text-2xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Free Shipping</h3>
                <p class="text-gray-500">Free shipping on orders over $50</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-undo text-2xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">Easy Returns</h3>
                <p class="text-gray-500">30-day return policy</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <i class="fas fa-headset text-2xl text-purple-600"></i>
                </div>
                <h3 class="font-bold text-lg mb-2">24/7 Support</h3>
                <p class="text-gray-500">Contact us anytime</p>
            </div>
        </div>
    </div>
</section>
@endsection
