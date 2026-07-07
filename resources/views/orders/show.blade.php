@extends('layouts.app')
@section('title', 'Order #' . $order->order_number . ' - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('orders.index') }}" class="text-purple-600 hover:text-purple-700"><i class="fas fa-arrow-left"></i></a>
        <h1 class="text-2xl font-bold text-gray-800">Order {{ $order->order_number }}</h1>
        <span class="px-3 py-1 rounded-full text-xs font-semibold
            @if($order->status == 'pending') bg-yellow-100 text-yellow-700
            @elseif($order->status == 'processing') bg-blue-100 text-blue-700
            @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
            @elseif($order->status == 'delivered') bg-green-100 text-green-700
            @else bg-red-100 text-red-700 @endif">
            {{ ucfirst($order->status) }}
        </span>
    </div>

    <!-- Order Timeline -->
    <div class="bg-white rounded-xl p-6 shadow mb-6">
        <h2 class="font-bold text-gray-800 mb-4">Order Status</h2>
        <div class="flex items-center justify-between">
            @php $statuses = ['pending', 'processing', 'shipped', 'delivered']; @endphp
            @foreach($statuses as $index => $status)
                <div class="flex flex-col items-center flex-1">
                    <div class="w-10 h-10 rounded-full flex items-center justify-center
                        @if(array_search($order->status, $statuses) >= $index) bg-purple-600 text-white
                        @else bg-gray-200 text-gray-400 @endif">
                        <i class="fas fa-check text-sm"></i>
                    </div>
                    <span class="text-xs mt-2 text-center {{ array_search($order->status, $statuses) >= $index ? 'text-purple-600 font-semibold' : 'text-gray-400' }}">{{ ucfirst($status) }}</span>
                </div>
                @if(!$loop->last)
                    <div class="flex-1 h-1 mx-2 {{ array_search($order->status, $statuses) >= $index + 1 ? 'bg-purple-600' : 'bg-gray-200' }}"></div>
                @endif
            @endforeach
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">
            <!-- Order Items -->
            <div class="bg-white rounded-xl p-6 shadow">
                <h2 class="font-bold text-gray-800 mb-4">Order Items</h2>
                <div class="space-y-4">
                    @foreach($order->items as $item)
                        <div class="flex gap-4 pb-4 border-b last:border-0">
                            @if($item->product && $item->product->image)
                                <img src="{{ asset('storage/' . $item->product->image) }}" class="w-16 h-16 object-cover rounded-lg">
                            @else
                                <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                                    <i class="fas fa-image text-gray-400"></i>
                                </div>
                            @endif
                            <div class="flex-1">
                                <p class="font-semibold text-gray-800">{{ $item->product->name ?? 'Deleted Product' }}</p>
                                @if($item->size)
                                    <p class="text-sm text-gray-500">Size: {{ $item->size }}</p>
                                @endif
                                <p class="text-sm text-gray-500">Qty: {{ $item->quantity }} x ${{ number_format($item->price, 2) }}</p>
                            </div>
                            <p class="font-bold text-gray-800">${{ number_format($item->price * $item->quantity, 2) }}</p>
                        </div>
                    @endforeach
                </div>

                <div class="mt-4 pt-4 border-t space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-gray-500">Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
                    <div class="flex justify-between"><span class="text-gray-500">Shipping</span><span>{{ $order->shipping_fee > 0 ? '$' . number_format($order->shipping_fee, 2) : 'FREE' }}</span></div>
                    <div class="flex justify-between text-lg font-bold"><span>Total</span><span class="text-purple-600">${{ number_format($order->total, 2) }}</span></div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white rounded-xl p-6 shadow">
                <h2 class="font-bold text-gray-800 mb-4">Shipping Details</h2>
                <div class="space-y-3 text-sm">
                    <p><span class="text-gray-500">Name:</span> {{ $order->shipping_name }}</p>
                    <p><span class="text-gray-500">Phone:</span> {{ $order->shipping_phone }}</p>
                    <p><span class="text-gray-500">City:</span> {{ $order->shipping_city }}</p>
                    <p><span class="text-gray-500">Address:</span> {{ $order->shipping_address }}</p>
                    @if($order->notes)
                        <p><span class="text-gray-500">Notes:</span> {{ $order->notes }}</p>
                    @endif
                </div>
            </div>

            <div class="bg-white rounded-xl p-6 shadow">
                <h2 class="font-bold text-gray-800 mb-4">Payment</h2>
                <div class="space-y-3 text-sm">
                    <p><span class="text-gray-500">Method:</span> {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
                    <p><span class="text-gray-500">Status:</span>
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            @if($order->payment_status == 'paid') bg-green-100 text-green-700
                            @elseif($order->payment_status == 'refunded') bg-yellow-100 text-yellow-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </p>
                    <p><span class="text-gray-500">Date:</span> {{ $order->created_at->format('M d, Y h:i A') }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
