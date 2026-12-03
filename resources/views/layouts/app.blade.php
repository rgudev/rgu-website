@php
    $assetVersion = static fn (string $path): int|string => file_exists(public_path($path))
        ? filemtime(public_path($path))
        : '1';

    $pageTitle = $title
        ?? (trim($__env->yieldContent('title')) ?: 'The Assam Royal Global University | Best University in Assam, India');

    $pageDescription = $metaDescription
        ?? (trim($__env->yieldContent('meta_description')) ?: 'Discover Royal Global University, the best private university in Assam offering world-class education, top-ranked faculty, modern infrastructure & 50+ UG & PG programs.');

    $pageKeywords = $metaKeywords
        ?? (trim($__env->yieldContent('meta_keywords')) ?: 'Best University in Assam');
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <meta name="keywords" content="{{ $pageKeywords }}">

    {{-- Favicons --}}
    <link rel="icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/30x30.png" sizes="32x32">
    <link rel="icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/192x192.png" sizes="192x192">
    <link rel="apple-touch-icon" href="https://bucket-0534zd.s3.ap-south-1.amazonaws.com/favicons/180x180.png">

    {{-- Fonts & Vendor Styles --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">

    {{-- Custom Site Styles --}}
    <link rel="stylesheet" href="{{ asset('new-web/css/style.css') }}?v={{ $assetVersion('new-web/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('new-web/css/global.css') }}?v={{ $assetVersion('new-web/css/global.css') }}">

    @livewireStyles
    @stack('styles')

    {{-- Head Analytics / Pixel --}}
    @include('frontend.partials.tracking-head')
</head>

<body>
    {{-- Header --}}
    @if(empty($hideHeader))
        @include('frontend.components.header')
    @endif

    {{-- Main Page Content (Supports both Livewire $slot and Blade @yield) --}}
    <main id="main-content">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    {{-- Footer --}}
    @if(empty($hideFooter))
        @include('frontend.components.footer')
    @endif

    {{-- Global Search Modal & Search Widget --}}
    @include('frontend.components.global-search')
    @includeIf('frontend.components.search-widget')

    {{-- Livewire & Global Scripts --}}
    @livewireScripts
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" defer></script>
    <script src="{{ asset('new-web/js/script.js') }}?v={{ $assetVersion('new-web/js/script.js') }}" defer></script>

    {{-- Page-Specific Scripts (e.g. Home sliders / modals pushed from views) --}}
    @stack('scripts')

    {{-- Body Tracking Scripts (NoPaperForms) --}}
    @include('frontend.partials.tracking-body')
</body>

</html>
