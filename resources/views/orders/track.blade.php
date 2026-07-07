@extends('layouts.app')
@section('title', 'Track Order - BarnaStore')

@section('content')
<div class="max-w-2xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"><i class="fas fa-search mr-2"></i>Track Your Order</h1>

    <div class="bg-white rounded-xl p-6 shadow mb-6">
        <form action="{{ route('orders.track') }}" method="GET">
            <div class="flex gap-4">
                <input type="text" name="order_number" value="{{ request('order_number') }}" placeholder="Enter your order number..." class="flex-1 border rounded-lg px-4 py-3 focus:ring-2 focus:ring-purple-500 focus:border-transparent" required>
                <button type="submit" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition font-semibold">
                    <i class="fas fa-search mr-2"></i>Track
                </button>
            </div>
        </form>
    </div>

    @if(request('order_number'))
        @if($order)
            <div class="bg-white rounded-xl p-6 shadow">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-800">{{ $order->order_number }}</h2>
                    <span class="px-3 py-1 rounded-full text-xs font-semibold
                        @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                        @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                        @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                        @elseif($order->status == 'delivered') bg-green-100 text-green-700
                        @else bg-red-100 text-red-700 @endif">
                        {{ ucfirst($order->status) }}
                    </span>
                </div>

                <div class="flex items-center justify-between mb-6">
                    @php $statuses = ['pending', 'processing', 'shipped', 'delivered']; @endphp
                    @foreach($statuses as $index => $status)
                        <div class="flex flex-col items-center flex-1">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs
                                @if(array_search($order->status, $statuses) >= $index) bg-purple-600 text-white
                                @else bg-gray-200 text-gray-400 @endif">
                                <i class="fas fa-check"></i>
                            </div>
                            <span class="text-xs mt-1 text-center {{ array_search($order->status, $statuses) >= $index ? 'text-purple-600 font-semibold' : 'text-gray-400' }}">{{ ucfirst($status) }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-1 mx-1 {{ array_search($order->status, $statuses) >= $index + 1 ? 'bg-purple-600' : 'bg-gray-200' }}"></div>
                        @endif
                    @endforeach
                </div>

                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div><span class="text-gray-500">Total:</span> <strong>${{ number_format($order->total, 2) }}</strong></div>
                    <div><span class="text-gray-500">Items:</span> <strong>{{ $order->items->count() }}</strong></div>
                    <div><span class="text-gray-500">Date:</span> <strong>{{ $order->created_at->format('M d, Y') }}</strong></div>
                    <div><span class="text-gray-500">Payment:</span> <strong>{{ ucfirst($order->payment_status) }}</strong></div>
                </div>

                <a href="{{ route('orders.show', $order->id) }}" class="block text-center bg-purple-600 text-white py-3 rounded-lg mt-6 hover:bg-purple-700 transition font-semibold">
                    View Full Details <i class="fas fa-arrow-right ml-2"></i>
                </a>
            </div>
        @else
            <div class="bg-white rounded-xl p-12 text-center shadow">
                <i class="fas fa-search text-5xl text-gray-300 mb-4"></i>
                <p class="text-gray-500 text-lg">No order found with that number.</p>
                <p class="text-gray-400 text-sm mt-2">Please check your order number and try again.</p>
            </div>
        @endif
    @else
        <div class="bg-white rounded-xl p-12 text-center shadow">
            <i class="fas fa-truck text-5xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg">Enter your order number to track your delivery.</p>
        </div>
    @endif
</div>
@endsection
