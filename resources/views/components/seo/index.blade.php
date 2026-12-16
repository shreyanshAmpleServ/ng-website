@props([
    'hasDefaultSchema' => true,
    'defaultSeo' => [],
    'seo' => []
])

@if (! empty($seo))
    <!-- SEO component -->
    <x-slot name="metaTitle">
        {{ $seo['metaTitle'] }}
    </x-slot>

    <x-slot name="metaDescription">
        {{ $seo['metaDescription'] ?? '' }}
    </x-slot>

    <x-slot name="metaKeywords">
        {{ $seo['metaKeywords'] ?? '' }}
    </x-slot>

    <x-slot name="advanceMetaTags">
        @if ($hasDefaultSchema)
            <!-- JSON Linked Data structured data: Help for Rich Snippet during google search -->
            <script type="application/ld+json">
                {
                    "@context": "https://schema.org",
                    "@type": "WebPage",
                    "name": "{{ $seo['metaTitle'] ?? $title }}",
                    "description": " {{ $seo['metaDescription'] ?? '' }}",
                    "url": "{{ url()->current() }}"
                }
            </script>
        @endif

        <!-- Facebook Social Sharing SEO -->
        <meta property="og:title" content="{{ $seo['metaTitle'] ?? $title }}" />
        <meta property="og:description" content="{{ $seo['metaDescription'] ?? '' }}"/>
        <meta property="og:url" content="{{ url()->current() }}"/>

        <!-- Twitter Social Sharing SEO -->
        <meta name="twitter:title" content="{{ $seo['metaTitle'] ?? $title }}">
        <meta name="twitter:description" content="{{ $seo['metaDescription'] ?? '' }}">
        
        <!-- SEO images -->
        @if (! empty($seo['metaImage']))
            <meta property="og:image" content="{{ env('API_BASE_URL') . $seo['metaImage']['url'] }}"/>
            <meta name="twitter:image" content="{{ env('API_BASE_URL') . $seo['metaImage']['url'] }}">
        @elseif (! empty($defaultSeo['featuredImage']))
            <meta property="og:image" content="{{ env('API_BASE_URL') . $defaultSeo['featuredImage']['url'] }}"/>
            <meta property="twitter:image" content="{{ env('API_BASE_URL') . $defaultSeo['featuredImage']['url'] }}"/>
        @endif

        <!-- Add more content on demand -->
        {{ $slot }}
    </x-slot>
@else
    <x-slot name="metaTitle">
        {{ $defaultSeo['title'] ?? '' }}
    </x-slot>

    <x-slot name="metaDescription">
        {{ $defaultSeo['description'] ?? '' }}
    </x-slot>
    
    <x-slot name="advanceMetaTags">
        @if ($hasDefaultSchema)
            <!-- JSON Linked Data structured data: Help for Rich Snippet during google search -->
            <script type="application/ld+json">
                {
                    "@context": "https://schema.org",
                    "@type": "WebPage",
                    "name": "{{ $defaultSeo['title'] ?? '' }}",
                    "description": "{{ $defaultSeo['description'] ?? '' }}",
                    "url": "{{ url()->current() }}"
                }
            </script>
        @endif

        <!-- Facebook Social Sharing SEO -->
        <meta property="og:title" content="{{ $defaultSeo['title'] ?? '' }}" />
        <meta property="og:description" content="{{ $defaultSeo['description'] ?? '' }}"/>
        <meta property="og:url" content="{{ url()->current() }}"/>

        <!-- Twitter Social Sharing SEO -->
        <meta name="twitter:title" content="{{ $defaultSeo['title'] ?? '' }}">
        <meta name="twitter:description" content="{{ $defaultSeo['description'] ?? '' }}">
        
        <!-- SEO images -->
        @if (! empty($defaultSeo['featuredImage']))
            <meta property="og:image" content="{{ env('API_BASE_URL') . $defaultSeo['featuredImage']['url'] }}"/>
            <meta property="twitter:image" content="{{ env('API_BASE_URL') . $defaultSeo['featuredImage']['url'] }}"/>
        @endif

        <!-- Add more content on demand -->
        {{ $slot }}
    </x-slot>
@endif