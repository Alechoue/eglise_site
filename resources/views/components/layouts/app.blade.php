@props([
    'title' => null,
    'description' => null,
])

@php
    $pageTitle = $title ? $title.' | '.config('church.short_name') : config('church.short_name');
    $pageDescription = $description ?: config('church.tagline');
    $pageUrl = url()->current();
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $pageTitle }}</title>
        <meta name="description" content="{{ $pageDescription }}">
        <link rel="canonical" href="{{ $pageUrl }}">
        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

        <meta property="og:type" content="website">
        <meta property="og:locale" content="fr_FR">
        <meta property="og:site_name" content="{{ config('church.short_name') }}">
        <meta property="og:title" content="{{ $pageTitle }}">
        <meta property="og:description" content="{{ $pageDescription }}">
        <meta property="og:url" content="{{ $pageUrl }}">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-50 font-sans text-slate-900 antialiased">
        <div class="flex min-h-screen flex-col">
            <x-header />

            <main class="flex-1">
                {{ $slot }}
            </main>

            <x-footer />
        </div>
    </body>
</html>
