<footer class="border-t border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 px-4 py-8 text-sm text-slate-600 sm:px-6 md:flex-row md:items-end md:justify-between lg:px-8">
        <div class="flex flex-col gap-1">
            <p class="font-semibold text-slate-900">{{ $siteSettings['name'] }}</p>
            <p>{{ $siteSettings['address'] }}, {{ $siteSettings['city'] }}</p>
        </div>

        <div class="flex flex-col gap-1 md:items-end">
            <a class="w-fit rounded-sm hover:text-brand-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700" href="mailto:{{ $siteSettings['email'] }}">
                {{ $siteSettings['email'] }}
            </a>
            <a class="w-fit rounded-sm hover:text-brand-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-brand-700" href="tel:{{ preg_replace('/[^0-9+]/', '', $siteSettings['phone']) }}">
                {{ $siteSettings['phone'] }}
            </a>
            <p class="mt-2">© {{ now()->year }} {{ $siteSettings['short_name'] }}</p>
        </div>
    </div>
</footer>
