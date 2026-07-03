<div class="bg-white rounded-xl overflow-hidden shadow hover:shadow-lg transition card-hover">
    <a href="{{ route('product.detail', $product->slug) }}">
        <div class="relative">
            @if($product->image)
                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-56 object-cover">
            @else
                <div class="w-full h-56 bg-gray-200 flex items-center justify-center">
                    <i class="fas fa-image text-4xl text-gray-400"></i>
                </div>
            @endif

            @if($product->sale_price)
                <span class="absolute top-2 left-2 bg-red-500 text-white text-xs px-2 py-1 rounded">
                    -{{ round((1 - $product->sale_price / $product->price) * 100) }}%
                </span>
            @endif

            @if($product->is_featured)
                <span class="absolute top-2 right-2 bg-purple-500 text-white text-xs px-2 py-1 rounded">
                    <i class="fas fa-star mr-1"></i>Featured
                </span>
            @endif
        </div>
    </a>

    <div class="p-4">
        <a href="{{ route('product.detail', $product->slug) }}">
            <p class="text-xs text-purple-600 font-semibold">{{ $product->category->name ?? '' }}</p>
            <h3 class="font-semibold text-gray-800 mt-1 line-clamp-2 hover:text-purple-600 transition">{{ $product->name }}</h3>
        </a>

        <div class="flex items-center mt-1">
            @for($i = 1; $i <= 5; $i++)
                <i class="fas fa-star text-xs {{ $i <= $product->average_rating ? 'text-yellow-400' : 'text-gray-300' }}"></i>
            @endfor
            <span class="text-xs text-gray-400 ml-1">({{ $product->reviews_count }})</span>
        </div>

        <div class="flex items-center justify-between mt-3">
            <div>
                @if($product->sale_price)
                    <span class="text-lg font-bold text-red-500">${{ number_format($product->sale_price, 2) }}</span>
                    <span class="text-sm text-gray-400 line-through ml-1">${{ number_format($product->price, 2) }}</span>
                @else
                    <span class="text-lg font-bold text-gray-800">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            <form action="{{ route('cart.add') }}" method="POST">
                @csrf
                <input type="hidden" name="product_id" value="{{ $product->id }}">
                <input type="hidden" name="quantity" value="1">
                <button type="submit" class="bg-purple-600 text-white w-9 h-9 rounded-full hover:bg-purple-700 transition flex items-center justify-center">
                    <i class="fas fa-cart-plus text-sm"></i>
                </button>
            </form>
        </div>
    </div>
</div>
