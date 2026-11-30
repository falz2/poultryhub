<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex min-h-12 w-full items-center justify-center px-4 py-3 bg-[#2E5329] border border-transparent rounded-xl font-semibold text-sm text-white tracking-wide shadow-[0_6px_16px_rgba(46,83,41,0.16)] hover:bg-[#23401F] focus:bg-[#23401F] active:bg-[#23401F] focus:outline-none focus:ring-2 focus:ring-[#2E5329] focus:ring-offset-2 disabled:opacity-50 transition ease-in-out duration-150 sm:w-auto']) }}>
    {{ $slot }}
</button>
