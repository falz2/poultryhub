@extends('layouts.portal')

@section('page-title', 'User directory')

@section('content')
    <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-xs font-extrabold uppercase tracking-[0.18em] text-[#4A7C59]">Administration · Community</p>
            <h1 class="mt-2 text-3xl font-black tracking-tight text-[#2B2B2B]">User directory</h1>
            <p class="mt-2 text-sm text-[#68695f]">Find accounts and review their marketplace roles and activity.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="farm-button border border-[#DED5C1] bg-white text-[#315D3E] hover:bg-[#F6F1E5]">Back to overview</a>
    </div>

    <section class="mt-6 overflow-hidden rounded-[14px] border border-[#e8dfcf] bg-white">
        <form method="GET" action="{{ route('admin.users') }}" class="flex flex-col gap-3 border-b border-[#EEE8DB] p-4 sm:flex-row">
            <label class="sr-only" for="user-search">Search users</label>
            <input id="user-search" name="search" value="{{ $filters['search'] ?? '' }}" type="search" placeholder="Search name or email" class="min-h-12 flex-1">
            <label class="sr-only" for="user-role">Filter by role</label>
            <select id="user-role" name="role" class="min-h-12 sm:w-52">
                <option value="">All roles</option>
                @foreach (['admin' => 'Administrator', 'farmer' => 'Farmer', 'supplier' => 'Feed supplier', 'consumer' => 'Consumer', 'student' => 'Former student', 'lecturer' => 'Former lecturer'] as $value => $label)
                    <option value="{{ $value }}" @selected(($filters['role'] ?? '') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            <button type="submit" class="farm-button bg-[#315D3E] text-white hover:bg-[#244F37]">Find accounts</button>
        </form>

        <div class="flex items-center justify-between px-5 py-4">
            <h2 class="font-extrabold text-[#2B2B2B]">Accounts</h2>
            <span class="text-xs font-bold text-[#68695f]">{{ number_format($users->total()) }} found</span>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] text-left">
                <thead class="bg-[#F6F2E8] text-[10px] font-extrabold uppercase tracking-[0.1em] text-[#575346]">
                    <tr><th class="px-5 py-3">Account</th><th class="px-4 py-3">Role</th><th class="px-4 py-3">Listings</th><th class="px-4 py-3">Orders</th><th class="px-5 py-3">Joined</th></tr>
                </thead>
                <tbody class="divide-y divide-[#EEE8DB] text-sm">
                    @forelse ($users as $user)
                        <tr class="transition-colors hover:bg-[#FCFAF4]">
                            <td class="px-5 py-4"><span class="block font-extrabold text-[#2B2B2B]">{{ $user->name }}</span><span class="mt-1 block text-xs text-[#68695f]">{{ $user->email }}</span></td>
                            <td class="px-4 py-4"><span class="status-pill status-neutral">{{ $user->roles->pluck('name')->map(fn ($name) => str($name)->replace('_', ' ')->title())->join(', ') ?: 'No role' }}</span></td>
                            <td class="px-4 py-4 font-bold text-[#575346]">{{ number_format($user->products_count) }}</td>
                            <td class="px-4 py-4 font-bold text-[#575346]">{{ number_format($user->purchases_count + $user->sales_count) }}</td>
                            <td class="whitespace-nowrap px-5 py-4 text-xs text-[#68695f]">{{ $user->created_at->format('M j, Y') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-[#68695f]">No accounts match those filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-[#EEE8DB] px-5 py-4">{{ $users->links() }}</div>
        @endif
    </section>
@endsection
