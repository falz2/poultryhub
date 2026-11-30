<x-guest-layout>
    <div class="min-h-screen bg-[#F7F5EE] px-4 py-8 sm:px-6">
        <header class="mx-auto flex max-w-4xl items-center justify-between gap-4">
            <a href="{{ route('login') }}" class="flex items-center gap-3">
                <img src="{{ asset('images/poultryhub-logo.svg') }}" alt="" class="h-11 w-11 rounded-xl">
                <span class="font-serif font-bold text-[#2E5329]">PoultryHub</span>
            </a>
            <a href="{{ route('register') }}" class="text-sm font-extrabold text-[#315D3E] hover:underline">Create an account</a>
        </header>
        <main class="mx-auto mt-8 max-w-4xl">
            <section class="rounded-2xl border border-[#e8dfcf] bg-white p-6 shadow-[0_8px_28px_rgba(91,74,50,0.07)] sm:p-10">
                <div class="prose max-w-none prose-headings:font-extrabold prose-headings:text-[#2B2B2B] prose-a:text-[#315D3E] prose-strong:text-[#2B2B2B]">
                    {!! $policy !!}
                </div>
            </section>
        </main>
    </div>
</x-guest-layout>
