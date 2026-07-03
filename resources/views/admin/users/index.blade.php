@extends('layouts.admin')

@section('title', 'Users - Admin')
@section('header', 'Users')

@section('content')
<form action="{{ route('admin.users.index') }}" method="GET" class="mb-6">
    <div class="flex gap-2">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Search users..."
               class="flex-1 border rounded-lg px-4 py-2 text-sm">
        <button class="bg-purple-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-purple-700">Search</button>
    </div>
</form>

<div class="bg-white rounded-xl shadow overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 text-left">
            <tr>
                <th class="px-4 py-3">User</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Phone</th>
                <th class="px-4 py-3">Orders</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Joined</th>
                <th class="px-4 py-3">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($users as $user)
                <tr class="border-t hover:bg-gray-50">
                    <td class="px-4 py-3">
                        <div class="flex items-center">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=7c3aed&color=fff" class="w-8 h-8 rounded-full mr-2">
                            <span class="font-medium text-gray-800">{{ $user->name }}</span>
                        </div>
                    </td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->email }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->phone ?? '-' }}</td>
                    <td class="px-4 py-3 text-gray-600">{{ $user->orders_count }}</td>
                    <td class="px-4 py-3">
                        @if($user->is_admin)
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-purple-100 text-purple-700">Admin</span>
                        @else
                            <span class="px-2 py-1 rounded text-xs font-semibold bg-gray-100 text-gray-700">Customer</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-gray-500 text-xs">{{ $user->created_at->format('M d, Y') }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-3">
                            <a href="{{ route('admin.users.show', $user->id) }}" class="text-blue-600 hover:text-blue-700">
                                <i class="fas fa-eye"></i>
                            </a>
                            @if($user->id !== auth()->id())
                                <form action="{{ route('admin.users.toggle-admin', $user->id) }}" method="POST" onsubmit="return confirm('Toggle admin status?')">
                                    @csrf
                                    @method('PATCH')
                                    <button class="text-yellow-600 hover:text-yellow-700">
                                        <i class="fas fa-shield-alt"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="px-4 py-12 text-center text-gray-400">No users found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-6">{{ $users->links() }}</div>
@endsection
