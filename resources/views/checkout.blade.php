@extends('layouts.app')
@section('title', 'Checkout - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"><i class="fas fa-credit-card mr-2"></i>Checkout</h1>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Shipping Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name *</label>
                            <input type="text" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('shipping_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Phone *</label>
                            <input type="text" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('shipping_phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Address *</label>
                            <textarea name="shipping_address" required rows="2" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('shipping_address', $user->address) }}</textarea>
                            @error('shipping_address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">City *</label>
                            <input type="text" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                            @error('shipping_city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Payment Method</h2>
                    <div class="space-y-3">
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-purple-50 {{ old('payment_method') == 'cash_on_delivery' ? 'border-purple-500 bg-purple-50' : '' }}">
                            <input type="radio" name="payment_method" value="cash_on_delivery" {{ old('payment_method', 'cash_on_delivery') == 'cash_on_delivery' ? 'checked' : '' }} class="text-purple-600 focus:ring-purple-500">
                            <div class="ml-3">
                                <p class="font-semibold text-gray-800"><i class="fas fa-money-bill-wave mr-2 text-green-600"></i>Cash on Delivery</p>
                                <p class="text-sm text-gray-500">Pay when you receive your order</p>
                            </div>
                        </label>
                        <label class="flex items-center p-4 border rounded-lg cursor-pointer hover:bg-purple-50 {{ old('payment_method') == 'bank_transfer' ? 'border-purple-500 bg-purple-50' : '' }}">
                            <input type="radio" name="payment_method" value="bank_transfer" {{ old('payment_method') == 'bank_transfer' ? 'checked' : '' }} class="text-purple-600 focus:ring-purple-500">
                            <div class="ml-3">
                                <p class="font-semibold text-gray-800"><i class="fas fa-university mr-2 text-blue-600"></i>Bank Transfer</p>
                                <p class="text-sm text-gray-500">Transfer to our bank account</p>
                            </div>
                        </label>
                    </div>
                    @error('payment_method')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="bg-white rounded-xl p-6 shadow">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Order Notes</h2>
                    <textarea name="notes" rows="3" placeholder="Any special instructions for your order..." class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">{{ old('notes') }}</textarea>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl p-6 shadow sticky top-24">
                    <h2 class="text-lg font-bold text-gray-800 mb-4">Order Summary</h2>
                    <div class="space-y-3 mb-4">
                        @foreach($cartItems as $item)
                            <div class="flex gap-3">
                                @if($item->product->image)
                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="w-12 h-12 object-cover rounded">
                                @else
                                    <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                                        <i class="fas fa-image text-gray-400 text-xs"></i>
                                    </div>
                                @endif
                                <div class="flex-1 text-sm">
                                    <p class="font-medium text-gray-800 line-clamp-1">{{ $item->product->name }}</p>
                                    <p class="text-gray-500">x{{ $item->quantity }}</p>
                                </div>
                                <p class="text-sm font-semibold">${{ number_format($item->product->effective_price * $item->quantity, 2) }}</p>
                            </div>
                        @endforeach
                    </div>
                    <hr class="my-4">
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>${{ number_format($subtotal, 2) }}</span></div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Shipping</span>
                            <span class="{{ $shipping == 0 ? 'text-green-600 font-semibold' : '' }}">{{ $shipping == 0 ? 'FREE' : '$' . number_format($shipping, 2) }}</span>
                        </div>
                        <hr>
                        <div class="flex justify-between text-lg font-bold">
                            <span>Total</span>
                            <span class="text-purple-600">${{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                    <button type="submit" class="w-full bg-purple-600 text-white py-3 rounded-lg mt-6 hover:bg-purple-700 transition font-semibold">
                        <i class="fas fa-lock mr-2"></i>Place Order
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection
