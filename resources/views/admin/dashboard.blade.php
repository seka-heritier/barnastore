@extends('layouts.admin')

@section('title', 'Dashboard - Admin')
@section('header', 'Dashboard')

@section('content')
<!-- Stats Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Revenue</p>
                <p class="text-2xl font-bold text-gray-800">${{ number_format($totalRevenue, 2) }}</p>
            </div>
            <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                <i class="fas fa-dollar-sign text-xl text-green-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Orders</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                <i class="fas fa-shopping-bag text-xl text-blue-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Products</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalProducts }}</p>
            </div>
            <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                <i class="fas fa-box text-xl text-purple-600"></i>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-gray-500 text-sm">Total Users</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalUsers }}</p>
            </div>
            <div class="w-12 h-12 bg-orange-100 rounded-full flex items-center justify-center">
                <i class="fas fa-users text-xl text-orange-600"></i>
            </div>
        </div>
    </div>
</div>

<!-- Order Status Cards -->
<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <a href="{{ route('admin.orders.index', ['status' => 'pending']) }}" class="bg-yellow-50 border border-yellow-200 rounded-xl p-4 hover:shadow transition">
        <p class="text-yellow-600 text-sm font-semibold">Pending</p>
        <p class="text-2xl font-bold text-yellow-700">{{ $pendingOrders }}</p>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'processing']) }}" class="bg-blue-50 border border-blue-200 rounded-xl p-4 hover:shadow transition">
        <p class="text-blue-600 text-sm font-semibold">Processing</p>
        <p class="text-2xl font-bold text-blue-700">{{ $processingOrders }}</p>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'shipped']) }}" class="bg-purple-50 border border-purple-200 rounded-xl p-4 hover:shadow transition">
        <p class="text-purple-600 text-sm font-semibold">Shipped</p>
        <p class="text-2xl font-bold text-purple-700">{{ $shippedOrders }}</p>
    </a>
    <a href="{{ route('admin.orders.index', ['status' => 'delivered']) }}" class="bg-green-50 border border-green-200 rounded-xl p-4 hover:shadow transition">
        <p class="text-green-600 text-sm font-semibold">Delivered</p>
        <p class="text-2xl font-bold text-green-700">{{ $deliveredOrders }}</p>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Orders -->
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Recent Orders</h2>
            <a href="{{ route('admin.orders.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-semibold">View All</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="text-left text-gray-500 border-b">
                    <tr>
                        <th class="pb-2">Order</th>
                        <th class="pb-2">Customer</th>
                        <th class="pb-2">Total</th>
                        <th class="pb-2">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentOrders as $order)
                        <tr class="border-b">
                            <td class="py-3">
                                <a href="{{ route('admin.orders.show', $order->id) }}" class="text-purple-600 hover:text-purple-700 font-semibold">
                                    {{ $order->order_number }}
                                </a>
                            </td>
                            <td class="py-3 text-gray-600">{{ $order->shipping_name }}</td>
                            <td class="py-3 font-semibold">${{ number_format($order->total, 2) }}</td>
                            <td class="py-3">
                                <span class="px-2 py-1 rounded-full text-xs font-semibold
                                    @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                                    @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                                    @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                                    @elseif($order->status == 'delivered') bg-green-100 text-green-700
                                    @else bg-red-100 text-red-700
                                    @endif">
                                    {{ ucfirst($order->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-6 text-center text-gray-400">No orders yet</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Low Stock Products -->
    <div class="bg-white rounded-xl p-6 shadow">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-lg font-bold text-gray-800">Low Stock Alert</h2>
            <a href="{{ route('admin.products.index') }}" class="text-purple-600 hover:text-purple-700 text-sm font-semibold">View All</a>
        </div>
        @forelse($lowStockProducts as $product)
            <div class="flex items-center justify-between py-3 border-b">
                <div class="flex items-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-10 h-10 rounded object-cover mr-3">
                    @else
                        <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center mr-3">
                            <i class="fas fa-image text-gray-400 text-xs"></i>
                        </div>
                    @endif
                    <div>
                        <p class="font-medium text-gray-800 text-sm">{{ $product->name }}</p>
                        <p class="text-xs text-gray-500">{{ $product->category->name ?? '' }}</p>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-sm font-bold {{ $product->stock == 0 ? 'text-red-600' : 'text-yellow-600' }}">
                        {{ $product->stock }} left
                    </span>
                </div>
            </div>
        @empty
            <p class="text-gray-400 text-center py-6">All products are well stocked!</p>
        @endforelse
    </div>
</div>

<!-- Top Products -->
@if($topProducts->count())
    <div class="bg-white rounded-xl p-6 shadow mt-8">
        <h2 class="text-lg font-bold text-gray-800 mb-4">Top Selling Products</h2>
        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
            @foreach($topProducts as $product)
                <div class="text-center">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" class="w-full h-32 object-cover rounded-lg mb-2">
                    @else
                        <div class="w-full h-32 bg-gray-200 rounded-lg mb-2 flex items-center justify-center">
                            <i class="fas fa-image text-gray-400"></i>
                        </div>
                    @endif
                    <p class="text-sm font-semibold text-gray-800 line-clamp-1">{{ $product->name }}</p>
                    <p class="text-xs text-gray-500">{{ $product->order_items_count }} sold</p>
                </div>
            @endforeach
        </div>
    </div>
@endif
@endsection
