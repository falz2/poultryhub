<x-guest-layout>
    <div class="min-h-screen bg-[#F7F5EE] px-4 py-8 sm:px-6">
        <div class="mx-auto flex w-full max-w-4xl flex-col items-center">
            <div>
                <x-authentication-card-logo />
            </div>

            <div class="mt-6 w-full rounded-2xl border border-[#E5E2D9] bg-white p-6 shadow-[0_8px_28px_rgba(28,36,30,0.07)] prose sm:p-10">
                {!! $terms !!}
            </div>
        </div>
    </div>
</x-guest-layout>
