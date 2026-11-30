<div class="grid min-h-screen w-full grid-cols-1 bg-[#F7F5EE] lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
    <section class="flex min-w-0 items-center justify-start bg-gradient-to-r from-[#2E5329] via-[#284A24] to-[#23401F] px-4 py-3 text-left text-white sm:px-6 lg:min-h-screen lg:flex-col lg:items-start lg:justify-between lg:bg-gradient-to-b lg:px-12 lg:py-14">
        {{ $logo }}
        <div class="ml-auto hidden max-w-sm text-right lg:ml-0 lg:mt-5 lg:block lg:text-left">
                <h2 class="text-xl font-extrabold sm:text-2xl">Fresh poultry. Trusted local farms.</h2>
                <p class="mt-2 text-sm leading-6 text-white/90">Connect with farmers, buyers, and suppliers across Uganda in one place.</p>
        </div>
    </section>

    <section class="flex min-h-[calc(100vh-4.5rem)] min-w-0 items-center justify-center px-4 py-8 sm:px-8 sm:py-10 lg:min-h-screen lg:px-12 lg:py-14">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </section>
</div>
