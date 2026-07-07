@extends('layouts.admin')

@section('title', 'Orders - Admin')
@section('header', 'Orders')

@section('content')
<!-- Status Tabs -->
<div class="flex flex-wrap gap-2 mb-6">
    @foreach(['all', 'pending', 'processing', 'shipped', 'delivered', 'cancelled'] as $status)
        <a href="{{ route('admin.orders.index', $status === 'all' ? [] : ['status' => $status]) }}"
           class="px-4 py-2 rounded-lg text-sm font-semibold transition
           {{ request('status', 'all') === $status ? 'bg-purple-600 text-white' : 'bg-white text-gray-600 hover:bg-purple-50' }}">
            {{ ucfirst($status) }}
            <span class="ml-1 text-xs">({{ $counts[$status] }})</span>
        </a>
    @endforeach
</div>

<!-- Search -->
<form action="{{ route('admin.orders.index') }}" method="GET" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search by order number, name, phone..."
               class="flex-1 border rounded-lg px-4 py-2 text-sm">
        @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <button class="bg-purple-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-purple-700">Search</button>
    </div>
</form>

<!-- Orders Table -->
<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">Order #</th>
                <th class="px-4 py-3">Customer</th>
                <th class="px-4 py-3">Items</th>
                <th class="px-4 py-3">Total</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Payment</th>
                <th class="px-4 py-3">Date</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-purple-600 hover:text-purple-700 font-semibold">
                            {{ $order->order_number }}
                        </a>
                    </td>
                    <td class="px-4 py-3">
                        <p class="font-medium text-gray-800">{{ $order->shipping_name }}</p>
                        <p class="text-xs text-gray-500">{{ $order->shipping_phone }}</p>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $order->items->count() }}</td>
                    <td class="px-4 py-3 font-bold text-purple-600">${{ number_format($order->total, 2) }}</td>
                    <td class="px-4 py-3">
                        <span class="px-2 py-1 rounded text-xs font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                            @elseif($order->status == 'delivered') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700
                            @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <span class="text-xs font-semibold {{ $order->payment_status == 'paid' ? 'text-green-600' : 'text-yellow-600' }}">
                            {{ ucfirst($order->payment_status) }}
                        </span>
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="text-purple-600 hover:text-purple-700">
                            <i class="fas fa-eye"></i>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="px-4 py-12 text-center text-gray-400">No orders found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $orders->links() }}</div>
@endsection
