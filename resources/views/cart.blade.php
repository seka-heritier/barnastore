@extends('layouts.app')
@section('title', 'Cart - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"><i class="fas fa-shopping-cart mr-2"></i>Shopping Cart</h1>

    @if($cartItems->count())
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-4">
                @foreach($cartItems as $item)
                    <div class="bg-white rounded-xl p-4 shadow flex gap-4">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-24 h-24 object-cover rounded-lg">
                        @else
                            <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <a href="{{ route('product.detail', $item->product->slug) }}" class="font-semibold text-gray-800 hover:text-purple-600">{{ $item->product->name }}</a>
                            @if($item->size)
                                <p class="text-sm text-gray-500">Size: {{ $item->size }}</p>
                            @endif
                            <p class="text-purple-600 font-bold mt-1">${{ number_format($item->product->effective_price, 2) }}</p>
                            <div class="flex items-center justify-between mt-3">
                                <form action="{{ route('cart.update', $item->id) }}" method="POST" class="flex items-center">
                                    @csrf
                                    @method('PUT')
                                    <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product->stock }}" class="w-16 border rounded px-2 py-1 text-sm text-center">
                                    <button type="submit" class="ml-2 text-sm text-purple-600 hover:text-purple-700"><i class="fas fa-sync-alt"></i></button>
                                </form>
                                <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-500 hover:text-red-600 text-sm"><i class="fas fa-trash mr-1"></i>Remove</button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-gray-800">${{ number_format($item->product->effective_price * $item->quantity, 2) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl p-6 shadow sticky top-24">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Order Summary</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-500">Subtotal ({{ $cartItems->sum('quantity') }} items)</span>
                            <span class="font-semibold">${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Shipping</span>
                            <span class="font-semibold {{ $shipping == 0 ? 'text-green-600' : '' }}">{{ $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) }}</span>
                        </div>
                        @if($shipping > 0)
                            <p class="text-xs text-green-600"><i class="fas fa-info-circle mr-1"></i>Add ${{ number_format(50 - $subtotal, 2) }} more for free shipping</p>
                        @endif
                        <hr>
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-purple-600">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <a href="{{ route('checkout.index') }}" class="block w-full bg-purple-600 text-white text-center py-3 rounded-lg mt-6 hover:bg-purple-700 transition font-semibold">
                        Proceed to Checkout <i class="fas fa-arrow-right ml-2"></i>
                    </a>
                    <a href="{{ route('shop') }}" class="block text-center text-sm text-purple-600 hover:text-purple-700 mt-3">
                        <i class="fas fa-arrow-left mr-1"></i>Continue Shopping
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="bg-white rounded-xl p-12 text-center shadow">
            <i class="fas fa-shopping-cart text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">Your cart is empty</p>
            <a href="{{ route('shop') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition inline-block">
                Start Shopping <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    @endif
</div>
@endsection
