@extends('layouts.portal')

@section('page-title', 'Listing review')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#4A7C59]">Administration · Marketplace</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-[#2B2B2B]">Listing review</h1>
            <p class="mt-2 text-sm text-[#68695f]">Review offers and control whether each listing is visible to customers.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="farm-button border border-[#DED5C1] bg-white text-[#315D3E] hover:bg-[#F6F1E5]">Back to overview</a>
    </div>

    <section class="mt-6 overflow-hidden rounded-[14px] border border-[#e8dfcf] bg-white">
        <form method="GET" action="{{ route('admin.products') }}" class="flex flex-col gap-3 border-b border-[#EEE8DB] p-4 sm:flex-row">
            <label class="sr-only" for="listing-search">Search listings</label>
            <input id="listing-search" name="search" value="{{ $filters['search'] ?? '' }}" type="search" placeholder="Search product or seller" class="min-h-12 flex-1">
            <label class="sr-only" for="listing-status">Filter by visibility</label>
            <select id="listing-status" name="status" class="min-h-12 sm:w-52">
                <option value="">All visibility states</option>
                <option value="active" @selected(($filters['status'] ?? '') === 'active')>Visible</option>
                <option value="inactive" @selected(($filters['status'] ?? '') === 'inactive')>Hidden</option>
            </select>
            <button type="submit" class="farm-button bg-[#315D3E] text-white hover:bg-[#244F37]">Find listings</button>
        </form>
        <div class="flex items-center justify-between px-5 py-4">
            <h2 class="font-extrabold text-[#2B2B2B]">Marketplace listings</h2>
            <span class="text-xs font-bold text-[#68695f]">{{ number_format($products->total()) }} found</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-left">
                <thead class="bg-[#F6F2E8] text-[10px] font-extrabold uppercase tracking-[0.1em] text-[#575346]">
                    <tr><th class="px-5 py-3">Listing</th><th class="px-4 py-3">Seller</th><th class="px-4 py-3">Price</th><th class="px-4 py-3">Stock</th><th class="px-4 py-3">Visibility</th><th class="px-5 py-3">Moderation</th></tr>
                </thead>
                <tbody class="divide-y divide-[#EEE8DB] text-sm">
                    @forelse ($products as $product)
                        <tr class="transition-colors hover:bg-[#FCFAF4]">
                            <td class="px-5 py-4"><span class="block font-extrabold text-[#2B2B2B]">{{ $product->name }}</span><span class="mt-1 block text-xs capitalize text-[#68695f]">{{ $product->category === 'feed' ? 'Poultry feed' : 'Poultry' }} · {{ $product->created_at->format('M j, Y') }}</span></td>
                            <td class="px-4 py-4 text-[#575346]">{{ $product->seller?->name ?? 'Account unavailable' }}</td>
                            <td class="whitespace-nowrap px-4 py-4 font-bold text-[#2B2B2B]">UGX {{ number_format($product->price) }} / {{ $product->unit }}</td>
                            <td class="px-4 py-4 font-bold text-[#575346]">{{ number_format($product->quantity) }}</td>
                            <td class="px-4 py-4"><span class="status-pill {{ $product->status === 'active' && $product->admin_approved ? 'status-active' : 'status-neutral' }}">{{ $product->status === 'active' && $product->admin_approved ? 'Visible' : 'Hidden' }}</span>@if (!$product->admin_approved)<span class="mt-1 block text-[10px] font-bold text-[#9A4E32]">Paused by admin</span>@elseif ($product->status !== 'active')<span class="mt-1 block text-[10px] text-[#68695f]">Hidden by seller</span>@endif</td>
                            <td class="px-5 py-4">
                                <form method="POST" action="{{ route('admin.products.status', $product) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="approved" value="{{ $product->admin_approved ? '0' : '1' }}">
                                    <button type="submit" class="min-h-12 text-xs font-extrabold {{ $product->admin_approved ? 'text-[#9A4E32] hover:text-[#7B3A2A]' : 'text-[#315D3E] hover:text-[#244F37]' }}">
                                        {{ $product->admin_approved ? 'Pause listing' : 'Clear admin pause' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-5 py-12 text-center text-sm text-[#68695f]">No listings match those filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($products->hasPages())
            <div class="border-t border-[#EEE8DB] px-5 py-4">{{ $products->links() }}</div>
        @endif
    </section>
@endsection
