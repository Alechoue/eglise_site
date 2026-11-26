@props(['photos'])

<div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($photos as $photo)
        <figure class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <img
                src="{{ \Illuminate\Support\Facades\Storage::disk('uploads')->url($photo->thumbnailPath()) }}"
                alt="{{ $photo->caption ?: 'Photo de la galerie' }}"
                loading="lazy"
                decoding="async"
                class="aspect-[3/2] w-full object-cover"
            >
            @if ($photo->caption)
                <figcaption class="p-4 text-sm text-slate-700">{{ $photo->caption }}</figcaption>
            @endif
        </figure>
    @endforeach
</div>
