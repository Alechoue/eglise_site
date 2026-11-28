<x-layouts.app
    title="Nous contacter"
    description="Contactez l’équipe de l’église par téléphone, e-mail ou via le formulaire."
>
    <section class="mx-auto max-w-3xl px-4 py-12 sm:px-6 lg:px-8 lg:py-16">
        <x-section-title
            title="Nous contacter"
            eyebrow="Contact"
        />

        @if (session('success'))
            <x-alert type="success" class="mb-6">
                {{ session('success') }}
            </x-alert>
        @endif

        <div class="mt-8 rounded-xl border border-slate-200 bg-white p-5 shadow-sm sm:p-8">
            <form method="POST" action="{{ route('contact.send') }}" class="space-y-6">
                @csrf

                <div>
                    <label for="name" class="mb-2 block text-sm font-semibold text-slate-800">Nom</label>
                    <input
                        id="name"
                        name="name"
                        type="text"
                        value="{{ old('name') }}"
                        maxlength="100"
                        required
                        class="block w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 shadow-sm focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    />
                    @error('name')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="email" class="mb-2 block text-sm font-semibold text-slate-800">Adresse électronique</label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        value="{{ old('email') }}"
                        maxlength="254"
                        required
                        class="block w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 shadow-sm focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    />
                    @error('email')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="message" class="mb-2 block text-sm font-semibold text-slate-800">Message</label>
                    <textarea
                        id="message"
                        name="message"
                        rows="7"
                        minlength="10"
                        maxlength="5000"
                        required
                        class="block w-full rounded-md border border-slate-300 px-3 py-2.5 text-slate-900 shadow-sm focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-200"
                    >{{ old('message') }}</textarea>
                    @error('message')
                        <p class="mt-2 text-sm text-red-700">{{ $message }}</p>
                    @enderror
                </div>

                <div class="hidden" aria-hidden="true">
                    <label for="website">Site web</label>
                    <input id="website" name="website" type="text" tabindex="-1" autocomplete="off" />
                </div>

                <x-button type="submit" variant="accent">Envoyer le message</x-button>
            </form>
        </div>
    </section>
</x-layouts.app>
