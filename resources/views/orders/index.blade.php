@extends('layouts.app')
@section('title', 'My Orders - BarnaStore')

@section('content')
<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-2xl font-bold text-gray-800 mb-6"><i class="fas fa-box mr-2"></i>My Orders</h1>

    @if($orders->count())
        <div class="space-y-4">
            @foreach($orders as $order)
                <div class="bg-white rounded-xl p-6 shadow">
                    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                        <div>
                            <a href="{{ route('orders.show', $order->id) }}" class="text-lg font-bold text-purple-600 hover:text-purple-700">{{ $order->order_number }}</a>
                            <p class="text-sm text-gray-500">{{ $order->created_at->format('M d, Y h:i A') }}</p>
                            <p class="text-sm text-gray-500">{{ $order->items->count() }} item(s)</p>
                        </div>
                        <div class="flex items-center gap-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold
                                @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                                @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                                @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                @else bg-red-100 text-red-700 @endif">
                                {{ ucfirst($order->status) }}
                            </span>
                            <span class="text-lg font-bold text-gray-800">${{ number_format($order->total, 2) }}</span>
                            <a href="{{ route('orders.show', $order->id) }}" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition text-sm">View Details</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-6">{{ $orders->links() }}</div>
    @else
        <div class="bg-white rounded-xl p-12 text-center shadow">
            <i class="fas fa-box-open text-6xl text-gray-300 mb-4"></i>
            <p class="text-gray-500 text-lg mb-4">You haven't placed any orders yet.</p>
            <a href="{{ route('shop') }}" class="bg-purple-600 text-white px-6 py-3 rounded-lg hover:bg-purple-700 transition inline-block">
                Start Shopping <i class="fas fa-arrow-right ml-2"></i>
            </a>
        </div>
    @endif
</div>
@endsection
