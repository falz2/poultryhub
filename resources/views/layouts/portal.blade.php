<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#F7F5EE">
    <title>@yield('page-title', 'PoultryHub') · PoultryHub</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/poultryhub-logo.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F7F5EE] font-sans text-[#1C241E] antialiased">
    @php($cartCount = array_sum(session('cart', [])))
    @php($unreadCount = auth()->user()->unreadNotifications()->count())
    <header class="sticky top-0 z-30 border-b border-[#e8dfcf] bg-[#fffdf7]/95 shadow-[0_3px_18px_rgba(91,74,50,0.05)] backdrop-blur">
        <div class="flex h-[4.5rem] items-center justify-between gap-2 px-4 sm:gap-3 lg:px-6">
            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <button type="button" data-sidebar-toggle aria-expanded="false" aria-controls="portal-sidebar" class="flex h-12 w-12 items-center justify-center rounded-xl border border-[#E5E2D9] bg-white text-[#2E5329] md:hidden" aria-label="Toggle navigation">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>
                <a href="{{ route('marketplace.index') }}" class="flex min-w-0 items-center gap-2 sm:gap-3">
                    <img src="{{ asset('images/poultryhub-logo.svg') }}" alt="" class="h-10 w-10 shrink-0 rounded-xl object-contain">
                    <span class="min-w-0">
                        <span class="block truncate font-serif text-base font-bold leading-tight text-[#2E5329] sm:text-lg">PoultryHub</span>
                        <span class="hidden text-[11px] text-[#5C665E] sm:block">Local Farm Network</span>
                    </span>
                </a>
            </div>
            <div class="flex shrink-0 items-center gap-0.5 sm:gap-2">
                <a href="{{ route('cart.index') }}" class="relative flex min-h-12 min-w-10 items-center justify-center rounded-xl px-2 text-sm font-extrabold text-[#1C241E] transition hover:bg-[#F3F2EC] hover:text-[#2E5329] lg:min-w-0 lg:px-3" aria-label="Shopping cart, {{ $cartCount }} items">
                    <svg class="h-5 w-5 lg:mr-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                    <span class="hidden lg:inline">Cart</span>
                    @if ($cartCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 flex h-5 min-w-5 items-center justify-center rounded-full bg-[#C88A2B] px-1 text-[10px] font-black text-white">{{ $cartCount }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.show') }}" class="flex h-11 w-11 items-center justify-center rounded-full bg-[#E8F1E6] text-xs font-black text-[#2E5329]" title="{{ auth()->user()->name }}" aria-label="Profile settings for {{ auth()->user()->name }}">{{ str(auth()->user()->name)->substr(0, 2)->upper() }}</a>
            </div>
        </div>
    </header>

    <div class="min-h-[calc(100vh-4.5rem)] md:flex">
        <aside id="portal-sidebar" class="hidden border-b border-[#E5E2D9] bg-white p-4 md:block md:min-h-[calc(100vh-4.5rem)] md:w-60 md:shrink-0 md:border-b-0 md:border-r md:px-4 md:py-6 lg:w-64 lg:px-5 lg:py-8" aria-label="Sidebar navigation">
            @if (in_array($role, ['farmer', 'supplier'], true))
                <p class="mb-3 px-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#777263]">Seller workspace</p>
                <nav class="flex flex-col gap-1" aria-label="Main navigation">
                    <a href="{{ route('seller.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('seller.dashboard') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">🏠 Overview</a>
                    <a href="{{ route('seller.products.index') }}" class="mobile-nav-link {{ request()->routeIs('seller.products.*') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">🥚 My products</a>
                    <a href="{{ route('seller.products.create') }}" class="mobile-nav-link">＋ Add a product</a>
                    <a href="{{ route('seller.orders') }}" class="mobile-nav-link {{ request()->routeIs('seller.orders*') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">📦 Orders received</a>
                    <a href="{{ route('marketplace.map') }}" class="mobile-nav-link {{ request()->routeIs('marketplace.map') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">🗺️ Farm map</a>
                    <a href="{{ route('seller.analytics') }}" class="mobile-nav-link {{ request()->routeIs('seller.analytics') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">📊 Analytics</a>
                    <div class="my-3 border-t border-slate-100"></div>
                    <a href="{{ route('marketplace.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">Browse marketplace</a>
                    <a href="{{ route('orders.index') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-600 hover:bg-slate-50">My purchases</a>
                </nav>
            @elseif ($role === 'admin')
                <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Administration</p>
                <nav class="flex flex-col gap-1" aria-label="Main navigation">
                    <a href="{{ route('admin.dashboard') }}" class="mobile-nav-link {{ request()->routeIs('admin.dashboard') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">Platform overview</a>
                    <a href="{{ route('admin.users') }}" class="mobile-nav-link {{ request()->routeIs('admin.users') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">User directory</a>
                    <a href="{{ route('admin.products') }}" class="mobile-nav-link {{ request()->routeIs('admin.products*') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">Listing review</a>
                    <a href="{{ route('marketplace.index') }}" class="mobile-nav-link">🛒 Marketplace</a>
                    <a href="{{ route('marketplace.map') }}" class="mobile-nav-link">🗺️ Farm map</a>
                </nav>
            @else
                <p class="mb-3 px-3 text-[10px] font-semibold uppercase tracking-[0.16em] text-slate-400">Marketplace</p>
                <nav class="flex flex-col gap-1" aria-label="Main navigation">
                    <a href="{{ route('marketplace.index') }}" class="mobile-nav-link {{ request()->routeIs('marketplace.index', 'marketplace.show') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">🛒 Browse products</a>
                    <a href="{{ route('marketplace.map') }}" class="mobile-nav-link {{ request()->routeIs('marketplace.map') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">🗺️ Farm map</a>
                    <a href="{{ route('orders.index') }}" class="mobile-nav-link {{ request()->routeIs('orders.*') ? 'bg-[#E8F1E6] text-[#2E5329]' : '' }}">📦 My orders</a>
                    <a href="{{ route('recurring-orders.index') }}" class="mobile-nav-link {{ request()->routeIs('recurring-orders.*') ? 'bg-[#EAF2E6] text-[#315D3E]' : '' }}">🔁 Recurring feed orders</a>
                </nav>
            @endif
            <div class="mt-4 flex flex-col gap-1 border-t border-[#EEE8DB] pt-3">
                <a href="{{ route('profile.show') }}" class="mobile-nav-link">👤 Profile settings</a>
                <a href="{{ route('addresses.index') }}" class="mobile-nav-link">📍 Delivery addresses</a>
                <a href="{{ route('messages.index') }}" class="mobile-nav-link">💬 Messages</a>
                <a href="{{ route('notifications.index') }}" class="mobile-nav-link">🔔 Notifications @if($unreadCount > 0)<span class="rounded-full bg-[#4A7C59] px-2 py-0.5 text-[10px] text-white">{{ $unreadCount }}</span>@endif</a>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="mt-3 border-t border-[#E5E2D9] pt-3">
                @csrf
                <button type="submit" class="mobile-nav-link w-full text-left">Log out</button>
            </form>
        </aside>

        <main class="flex min-w-0 flex-1 flex-col px-4 pb-24 pt-4 sm:px-6 sm:pt-6 md:pb-8 lg:px-8">
            <div class="flex-1">
                <nav aria-label="Marketplace shortcuts" class="shortcut-nav -mx-4 mb-5 flex min-w-0 gap-2 overflow-x-auto px-4 pb-1 sm:-mx-6 sm:px-6 lg:-mx-8 lg:px-8">
                    <a href="{{ route('marketplace.map') }}" aria-current="{{ request()->routeIs('marketplace.map') ? 'page' : 'false' }}" class="shortcut-pill {{ request()->routeIs('marketplace.map') ? 'shortcut-pill-active' : '' }}">Map &amp; Location</a>
                    <a href="{{ route('marketplace.index') }}" aria-current="{{ request()->routeIs('marketplace.index', 'marketplace.show') && !request()->query('category') ? 'page' : 'false' }}" class="shortcut-pill {{ request()->routeIs('marketplace.index', 'marketplace.show') && !request()->query('category') ? 'shortcut-pill-active' : '' }}">Browse Products</a>
                    <a href="{{ route('marketplace.index', ['category' => 'feed']) }}" aria-label="Browse feed suppliers" aria-current="{{ request()->routeIs('marketplace.index') && request()->query('category') === 'feed' ? 'page' : 'false' }}" class="shortcut-pill {{ request()->routeIs('marketplace.index') && request()->query('category') === 'feed' ? 'shortcut-pill-active' : '' }}">My Suppliers</a>
                </nav>
                @if (session('success'))
                    <div role="status" data-dismissible-alert class="mb-5 flex items-start justify-between gap-3 rounded-2xl border border-[#BFD2B9] bg-[#E8F1E6] px-4 py-3 text-sm font-semibold text-[#2E5329]"><span>{{ session('success') }}</span><button type="button" data-dismiss-alert class="-mr-2 -mt-2 flex h-10 w-10 shrink-0 items-center justify-center rounded-full text-lg text-[#2E5329] hover:bg-white/70" aria-label="Dismiss message">&times;</button></div>
                @endif
                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-[14px] border border-[#efcbbb] bg-[#fff1e8] px-4 py-3 text-sm font-bold text-[#7B3A2A]">{{ session('error') }}</div>
                @endif
                @error('cart')
                    <div role="alert" class="mb-5 rounded-[14px] border border-[#efcbbb] bg-[#fff1e8] px-4 py-3 text-sm font-bold text-[#7B3A2A]">{{ $message }}</div>
                @enderror
                @yield('content')
            </div>
            <footer class="mt-12 border-t border-[#E5E2D9] pt-5 text-xs text-[#5C665E]">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <span>© {{ now()->format('Y') }} PoultryHub</span>
                    <span class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-4">
                        <a href="{{ route('policy.show') }}" class="font-bold text-[#315D3E] hover:underline">Privacy Policy</a>
                        <span>Connecting poultry farmers, feed suppliers and consumers across Uganda</span>
                    </span>
                </div>

            </footer>
        </main>
    </div>

    <nav class="fixed inset-x-0 bottom-0 z-30 border-t border-[#E5E2D9] bg-white px-4 pb-[max(env(safe-area-inset-bottom),0.5rem)] pt-2 shadow-[0_-5px_20px_rgba(28,36,30,0.07)] md:hidden" aria-label="Quick navigation">
        <div class="quick-nav-items mx-auto grid max-w-xl grid-cols-4 gap-1">
            <a href="{{ route('marketplace.map') }}" aria-current="{{ request()->routeIs('marketplace.map') ? 'page' : 'false' }}" class="quick-nav-link {{ request()->routeIs('marketplace.map') ? 'quick-nav-link-active' : '' }}"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21s7-6.1 7-12a7 7 0 1 0-14 0c0 5.9 7 12 7 12Z"/><circle cx="12" cy="9" r="2.2"/></svg><span>Map</span></a>
            <a href="{{ in_array($role, ['farmer', 'supplier'], true) ? route('seller.products.index') : route('marketplace.index') }}" aria-current="{{ in_array($role, ['farmer', 'supplier'], true) ? (request()->routeIs('seller.products.*') ? 'page' : 'false') : (request()->routeIs('marketplace.index', 'marketplace.show') ? 'page' : 'false') }}" class="quick-nav-link {{ (in_array($role, ['farmer', 'supplier'], true) && request()->routeIs('seller.products.*')) || (!in_array($role, ['farmer', 'supplier'], true) && request()->routeIs('marketplace.index', 'marketplace.show')) ? 'quick-nav-link-active' : '' }}"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M4 5h16v15H4zM8 9h8M8 13h8M8 17h4"/></svg><span>{{ in_array($role, ['farmer', 'supplier'], true) ? 'Products' : 'Market' }}</span></a>
            <a href="{{ route('cart.index') }}" aria-current="{{ request()->routeIs('cart.index') ? 'page' : 'false' }}" aria-label="Cart, {{ $cartCount }} items" class="quick-nav-link {{ request()->routeIs('cart.index') ? 'quick-nav-link-active' : '' }}"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M3 4h2l2.2 10.1a2 2 0 0 0 2 1.6h8.5a2 2 0 0 0 2-1.6L21 8H6"/><circle cx="10" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg><span>Cart{{ $cartCount ? ' · '.$cartCount : '' }}</span></a>
            <a href="{{ route('profile.show') }}" aria-current="{{ request()->routeIs('profile.*') ? 'page' : 'false' }}" class="quick-nav-link {{ request()->routeIs('profile.*') ? 'quick-nav-link-active' : '' }}"><svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3.5"/><path stroke-linecap="round" stroke-linejoin="round" d="M5 20a7 7 0 0 1 14 0"/></svg><span>Profile</span></a>
        </div>
    </nav>
    <script>
        const sidebarToggle = document.querySelector('[data-sidebar-toggle]');
        const sidebar = document.getElementById('portal-sidebar');

        sidebarToggle?.addEventListener('click', () => {
            const isExpanded = sidebarToggle.getAttribute('aria-expanded') === 'true';
            sidebarToggle.setAttribute('aria-expanded', String(!isExpanded));
            sidebar?.classList.toggle('hidden', isExpanded);
        });
    </script>
</body>
</html>
