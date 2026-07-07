@extends('layouts.admin')
@section('title', 'User Details - Admin')
@section('header', 'User: ' . $user->name)

@section('content')
<div class="flex items-center gap-4 mb-6">
    <a href="{{ route('admin.users.index') }}" class="text-purple-600 hover:text-purple-700"><i class="fas fa-arrow-left"></i></a>
    <h2 class="text-xl font-bold text-gray-800">{{ $user->name }}</h2>
    @if($user->is_admin)
        <span class="px-2 py-1 bg-purple-100 text-purple-700 rounded text-xs font-semibold">Admin</span>
    @endif
</div>

<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
    <div class="bg-white rounded-xl p-6 shadow">
        <h3 class="font-bold text-gray-800 mb-3">Contact Info</h3>
        <div class="space-y-2 text-sm">
            <p><i class="fas fa-envelope mr-2 text-gray-400"></i>{{ $user->email }}</p>
            <p><i class="fas fa-phone mr-2 text-gray-400"></i>{{ $user->phone ?? 'N/A' }}</p>
            <p><i class="fas fa-map-marker-alt mr-2 text-gray-400"></i>{{ $user->address ?? 'N/A' }}, {{ $user->city ?? '' }}</p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow">
        <h3 class="font-bold text-gray-800 mb-3">Account</h3>
        <div class="space-y-2 text-sm">
            <p>Joined: <strong>{{ $user->created_at->format('M d, Y') }}</strong></p>
            <p>Orders: <strong>{{ $user->orders->count() }}</strong></p>
        </div>
    </div>
    <div class="bg-white rounded-xl p-6 shadow">
        <h3 class="font-bold text-gray-800 mb-3">Actions</h3>
        <form action="{{ route('admin.users.toggle-admin', $user) }}" method="POST">
            @csrf @method('PATCH')
            <button type="submit" class="w-full border rounded-lg px-4 py-2 text-sm hover:bg-gray-50 transition mb-2">
                <i class="fas fa-shield-alt mr-2"></i>{{ $user->is_admin ? 'Remove Admin' : 'Make Admin' }}
            </button>
        </form>
    </div>
</div>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <div class="px-6 py-4 border-b">
        <h3 class="font-bold text-gray-800">Recent Orders</h3>
    </div>
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-6 py-3 text-gray-500 font-medium">Order #</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Total</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Status</th>
                <th class="px-6 py-3 text-gray-500 font-medium">Date</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($user->orders as $order)
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4">
                        <a href="{{ route('admin.orders.show', $order) }}" class="text-purple-600 hover:text-purple-700 font-semibold">{{ $order->order_number }}</a>
                    </td>
                    <td class="px-6 py-4 font-semibold">${{ number_format($order->total, 2) }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-semibold
                            @if($order->status == 'pending') bg-yellow-100 text-yellow-700
                            @elseif($order->status == 'processing') bg-blue-100 text-blue-700
                            @elseif($order->status == 'shipped') bg-purple-100 text-purple-700
                            @elseif($order->status == 'delivered') bg-green-100 text-green-700
                            @else bg-red-100 text-red-700 @endif">
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-gray-500">{{ $order->created_at->format('M d, Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="px-6 py-8 text-center text-gray-400">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
