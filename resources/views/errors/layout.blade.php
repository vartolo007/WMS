{{--
    Shared layout of the error pages (403, 404, 419, 429, 500, 503), in Arabic instead of Laravel's English defaults.
    It must render even when the error is the database itself, so every lookup is wrapped in rescue():
    the company colour falls back to the default colour, and a missing Vite build falls back to no stylesheet.
--}}
@php
    $platform = config('app.name');
    $primaryColor = rescue(fn () => auth()->user()?->company?->primary_color, null, false) ?? config('wms.default_color');
    $styles = rescue(fn () => app(\Illuminate\Foundation\Vite::class)(['resources/css/app.css']), '', false);
@endphp
<!DOCTYPE html>
<html lang="ar" dir="rtl">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>@yield('title') · {{ $platform }}</title>
        <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
        <meta name="author" content="عبد الرحمن الأزهري">
        <meta name="generator" content="WMS {{ config('wms.build') }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=ibm-plex-sans-arabic:400,500,600,700&display=swap" rel="stylesheet" />

        {!! $styles !!}
        <style>
            :root {
                --color-primary: {{ $primaryColor }};
                --color-primary-dark: color-mix(in srgb, var(--color-primary) 85%, black);
                --color-primary-light: color-mix(in srgb, var(--color-primary) 9%, white);
                --color-primary-ring: color-mix(in srgb, var(--color-primary) 35%, white);
            }
        </style>
    </head>
    <body class="bg-canvas font-sans text-ink antialiased">
        <main class="flex min-h-screen items-center justify-center px-4 py-10">
            <div class="flex w-full max-w-[460px] flex-col items-center gap-4 rounded-xl border border-line bg-white px-6 py-10 text-center sm:px-10">
                <span class="text-[56px] font-bold leading-none text-primary" dir="ltr">@yield('code')</span>
                <h1 class="text-xl font-bold sm:text-2xl">@yield('title')</h1>
                <p class="text-[15px] leading-7 text-muted">@yield('message')</p>
                <div class="mt-2 flex flex-wrap justify-center gap-2">
                    @hasSection('action')
                        @yield('action')
                    @else
                        <a href="{{ url('/dashboard') }}" class="inline-flex h-11 items-center rounded-lg bg-primary px-5 text-[15px] font-semibold text-white hover:bg-primary-dark">رجوع للوحة التحكم</a>
                    @endif
                </div>
                <span class="mt-4 text-xs text-muted">{{ $platform }}</span>
            </div>
        </main>
    </body>
</html>
