@extends('layouts.admin')

@section('title', 'Order Details - Admin')
@section('header', 'Order ' . $order->order_number)

@section('content')
<a href="{{ route('admin.orders.index') }}" class="text-purple-600 hover:text-purple-700 mb-4 inline-block text-sm">
    <i class="fas fa-arrow-left mr-1"></i>Back to Orders
</a>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <!-- Order Items -->
        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Order Items</h2>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex gap-4 p-3 bg-gray-50 rounded-lg">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}" class="w-16 h-16 object-cover rounded-lg">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                <i class="fas fa-image text-gray-400"></i>
                            </div>
                        @endif
                        <div class="flex-1">
                            <p class="font-semibold text-gray-800">{{ $item->product->name }}</p>
                            @if($item->size)
                                <p class="text-sm text-gray-500">Size: {{ $item->size }}</p>
                            @endif
                            <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} x ${{ number_format($item->price, 2) }}</p>
                        </div>
                        <p class="font-bold">${{ number_format($item->price * $item->quantity, 2) }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Update Status -->
        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Update Status</h2>
            <form action="{{ route('admin.orders.update-status', $order->id) }}" method="POST" class="flex gap-4">
                @csrf
                @method('PATCH')
                <select name="status" class="border rounded-lg px-4 py-2 flex-1 focus:ring-2 focus:ring-purple-500">
                    @foreach(['pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
                        <option value="{{ $status }}" {{ $order->status === $status ? 'selected' : '' }}>{{ ucfirst($status) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                    Update
                </button>
            </form>
        </div>

        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Update Payment</h2>
            <form action="{{ route('admin.orders.update-payment', $order->id) }}" method="POST" class="flex gap-4">
                @csrf
                @method('PATCH')
                <select name="payment_status" class="border rounded-lg px-4 py-2 flex-1 focus:ring-2 focus:ring-purple-500">
                    @foreach(['unpaid', 'paid', 'refunded'] as $ps)
                        <option value="{{ $ps }}" {{ $order->payment_status === $ps ? 'selected' : '' }}>{{ ucfirst($ps) }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                    Update
                </button>
            </form>
        </div>
    </div>

    <!-- Sidebar -->
    <div class="space-y-6">
        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Order Summary</h2>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Subtotal</span>
                    <span>${{ number_format($order->subtotal, 2) }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Shipping</span>
                    <span>{{ $order->shipping_fee == 0 ? 'FREE' : '$' . number_format($order->shipping_fee, 2) }}</span>
                </div>
                <hr>
                <div class="flex justify-between text-lg font-bold">
                    <span>Total</span>
                    <span class="text-purple-600">${{ number_format($order->total, 2) }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Customer Info</h2>
            <div class="space-y-2 text-sm text-gray-600">
                <p><i class="fas fa-user mr-2 text-purple-600"></i>{{ $order->shipping_name }}</p>
                <p><i class="fas fa-phone mr-2 text-purple-600"></i>{{ $order->shipping_phone }}</p>
                <p><i class="fas fa-envelope mr-2 text-purple-600"></i>{{ $order->user->email }}</p>
                <p><i class="fas fa-map-marker-alt mr-2 text-purple-600"></i>{{ $order->shipping_address }}, {{ $order->shipping_city }}</p>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Payment Info</h2>
            <div class="space-y-2 text-sm text-gray-600">
                <p>Method: <span class="font-semibold">{{ str_replace('_', ' ', ucfirst($order->payment_method)) }}</span></p>
                <p>Status: <span class="font-semibold {{ $order->payment_status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">{{ ucfirst($order->payment_status) }}</span></p>
            </div>
        </div>

        <div class="bg-white rounded-xl p-6 shadow">
            <h2 class="font-bold text-gray-800 mb-4">Order Info</h2>
            <div class="space-y-2 text-sm text-gray-600">
                <p>Order #: <span class="font-semibold">{{ $order->order_number }}</span></p>
                <p>Date: <span class="font-semibold">{{ $order->created_at->format('M d, Y h:i A') }}</span></p>
                @if($order->notes)
                    <p class="mt-2 p-2 bg-gray-50 rounded text-xs"><strong>Notes:</strong> {{ $order->notes }}</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
