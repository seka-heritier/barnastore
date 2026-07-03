@extends('layouts.app')
@section('title', $product->name . ' - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <nav class="text-sm text-gray-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-purple-600">Home</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop') }}" class="hover:text-purple-600">Shop</a>
        <span class="mx-2">/</span>
        <a href="{{ route('shop', ['category' => $product->category->slug ?? '']) }}" class="hover:text-purple-600">{{ $product->category->name ?? '' }}</a>
        <span class="mx-2">/</span>
        <span class="text-gray-800">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
        <div>
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-96 object-cover rounded-xl shadow" id="mainImage">
            @else
                <div class="w-full h-96 bg-gray-200 rounded-xl flex items-center justify-center">
                    <i class="fas fa-image text-6xl text-gray-400"></i>
                </div>
            @endif
            @if($product->gallery && count($product->gallery) > 0)
                <div class="flex gap-3 mt-4 overflow-x-auto">
                    <img src="{{ asset('storage/' . $product->image) }}" class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-purple-500" onclick="document.getElementById('mainImage').src=this.src">
                    @foreach($product->gallery as $img)
                        <img src="{{ asset('storage/' . $img) }}" class="w-20 h-20 object-cover rounded-lg cursor-pointer border-2 border-transparent hover:border-purple-500" onclick="document.getElementById('mainImage').src=this.src">
                    @endforeach
                </div>
            @endif
        </div>

        <div>
            <span class="text-purple-600 font-semibold text-sm">{{ $product->category->name ?? '' }}</span>
            <h1 class="text-3xl font-bold text-gray-800 mt-1">{{ $product->name }}</h1>
            <div class="flex items-center mt-3">
                @for($i = 1; $i <= 5; $i++)
                    <i class="fas fa-star {{ $i <= $product->average_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                @endfor
                <span class="text-gray-500 ml-2">({{ $product->reviews_count }} reviews)</span>
                @if($product->stock > 0)
                    <span class="ml-4 text-green-600 text-sm"><i class="fas fa-check-circle mr-1"></i>In Stock ({{ $product->stock }})</span>
                @else
                    <span class="ml-4 text-red-500 text-sm"><i class="fas fa-times-circle mr-1"></i>Out of Stock</span>
                @endif
            </div>
            <div class="mt-4">
                @if($product->sale_price)
                    <span class="text-3xl font-bold text-red-500">${{ number_format($product->sale_price, 2) }}</span>
                    <span class="text-xl text-gray-400 line-through ml-3">${{ number_format($product->price, 2) }}</span>
                    <span class="bg-red-100 text-red-600 text-sm px-2 py-1 rounded ml-3">Save ${{ number_format($product->price - $product->sale_price, 2) }}</span>
                @else
                    <span class="text-3xl font-bold text-gray-800">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            <p class="text-gray-600 mt-6 leading-relaxed">{{ $product->description }}</p>
            @if($product->size)
                <div class="mt-4">
                    <span class="text-sm font-semibold text-gray-700">Available Sizes:</span>
                    <span class="text-gray-600 ml-2">{{ $product->size }}</span>
                </div>
            @endif
            @if($product->stock > 0)
                <form action="{{ route('cart.add') }}" method="POST" class="mt-8">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                    <div class="flex items-center gap-4">
                        <div class="flex items-center border rounded-lg">
                            <button type="button" onclick="updateQty(-1)" class="px-4 py-2 text-gray-600 hover:bg-gray-100">-</button>
                            <input type="number" name="quantity" id="quantity" value="1" min="1" max="{{ $product->stock }}" class="w-16 text-center border-0 focus:ring-0">
                            <button type="button" onclick="updateQty(1)" class="px-4 py-2 text-gray-600 hover:bg-gray-100">+</button>
                        </div>
                        <button type="submit" class="bg-purple-600 text-white px-8 py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
                            <i class="fas fa-cart-plus mr-2"></i>Add to Cart
                        </button>
                    </div>
                </form>
            @endif
            <div class="mt-8 grid grid-cols-2 gap-4 text-sm text-gray-500">
                <div class="flex items-center"><i class="fas fa-shipping-fast mr-2 text-purple-600"></i>Free shipping over $50</div>
                <div class="flex items-center"><i class="fas fa-undo mr-2 text-purple-600"></i>30-day returns</div>
                <div class="flex items-center"><i class="fas fa-shield-alt mr-2 text-purple-600"></i>Secure payment</div>
                <div class="flex items-center"><i class="fas fa-tag mr-2 text-purple-600"></i>Best price guaranteed</div>
            </div>
        </div>
    </div>

    <div class="mt-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Customer Reviews</h2>
        @if($product->reviews->count())
            <div class="space-y-4">
                @foreach($product->reviews as $review)
                    <div class="bg-white rounded-xl p-6 shadow">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=7c3aed&color=fff" class="w-10 h-10 rounded-full mr-3">
                                <div>
                                    <p class="font-semibold text-gray-800">{{ $review->user->name }}</p>
                                    <div class="flex">
                                        @for($i = 1; $i <= 5; $i++)
                                            <i class="fas fa-star text-sm {{ $i <= $review->rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
                                        @endfor
                                    </div>
                                </div>
                            </div>
                            <span class="text-sm text-gray-400">{{ $review->created_at->diffForHumans() }}</span>
                        </div>
                        @if($review->comment)
                            <p class="text-gray-600 mt-3">{{ $review->comment }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-xl p-8 text-center shadow">
                <p class="text-gray-500">No reviews yet. Be the first to review this product!</p>
            </div>
        @endif
    </div>

    @if($relatedProducts->count())
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">Related Products</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">
                @foreach($relatedProducts as $product)
                    @include('components.product-card', ['product' => $product])
                @endforeach
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script>
function updateQty(delta) {
    const input = document.getElementById('quantity');
    const newVal = parseInt(input.value) + delta;
    if (newVal >= 1 && newVal <= parseInt(input.max)) {
        input.value = newVal;
    }
}
</script>
@endpush
@endsection
