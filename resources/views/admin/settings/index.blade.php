@extends('layouts.admin')
@section('title', 'Settings - Admin')
@section('header', 'Store Settings')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-xl p-6 shadow">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <h2 class="text-lg font-bold text-gray-800 mb-4">General Settings</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Store Name *</label>
                    <input type="text" name="store_name" value="{{ $settings['store_name'] }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Store Email *</label>
                    <input type="email" name="store_email" value="{{ $settings['store_email'] }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
                    <input type="text" name="store_phone" value="{{ $settings['store_phone'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Currency</label>
                    <input type="text" name="currency" value="{{ $settings['currency'] }}" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="store_address" rows="2" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">{{ $settings['store_address'] }}</textarea>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Store Logo</label>
                @if($settings['store_logo'])
                    <img src="{{ asset('storage/' . $settings['store_logo']) }}" class="w-20 h-20 object-cover rounded mb-2">
                @endif
                <input type="file" name="store_logo" accept="image/*" class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
            </div>

            <hr class="my-6">
            <h2 class="text-lg font-bold text-gray-800 mb-4">Shipping Settings</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Shipping Fee ($) *</label>
                    <input type="number" step="0.01" name="shipping_fee" value="{{ $settings['shipping_fee'] }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Free Shipping Min ($) *</label>
                    <input type="number" step="0.01" name="free_shipping_min" value="{{ $settings['free_shipping_min'] }}" required class="w-full border rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500">
                </div>
            </div>

            <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 transition">
                <i class="fas fa-save mr-2"></i>Save Settings
            </button>
        </form>
    </div>
</div>
@endsection
