@props([
    'hasHeader'  => true,
    'hasFooter'  => true,
])

<!DOCTYPE html>
<html lang="en">
<head>
    <!-- Title slot -->
    <title>{{ $metaTitle ?? '' }}</title>

    <!-- All meta deatils -->
    @php $metaDetails = getGlobalEntity('site_meta_', $searchInSubstring = true); @endphp

    <meta http-equiv="content-type" content="text/html;charset=UTF-8" />
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />

    <!-- Meta description -->
    <meta name="description" content="{{ $metaDescription ?? '' }}">

    <!-- Meta keywords -->
    <meta name="keywords" content="{{ $metaKeywords ?? '' }}">

    <!-- Add advance meta tags: SEO -->
    {{ $advanceMetaTags ?? '' }}

    <!-- Meta Author -->
    @if (! empty($metaDetails['site_meta_author']))
        <meta name="author" content="{{ $metaDetails['site_meta_author']['value'] }}">
    @endif

    <!-- Link css files -->
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/webslidemenu/all.css') }}">
    <link rel="stylesheet" type="text/css" id="effect" media="all" href="{{ asset('css/webslidemenu/dropdown-effects/fade-down.css') }}">
    <link rel="stylesheet" type="text/css" media="all" href="{{ asset('css/webslidemenu/webslidemenu.css') }}">
    <link rel="stylesheet" type="text/css" id="theme" media="all" href="{{ asset('css/webslidemenu/color-skins/white-red.css') }}">
    <link rel="stylesheet" href="{{ asset('css/webslidemenu/demo.css') }}">
    <link rel="stylesheet" href="{{ asset('css/flat-picker.css') }}">
    <link rel="stylesheet" href="{{ asset('css/webslidemenu/custome.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}?v={{ strtotime(now()) }}">

    <!-- CDNs -->
        <!-- Boostrap icons -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

        <!-- Swiper Slider -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

    <!-- Link js files -->
    <script src="{{ asset(mix('js/app.js')) }}?v={{ strtotime(now()) }}"></script>

    <!-- Add dynamic css -->
    @stack('styles')

    <!-- Dynamic: Add Css from STRAPI CRM -->
    @php $dynamicCssFromStrapi = getGlobalEntity('dynamic_embedded_css_', $searchInSubstring = true); @endphp

    @foreach($dynamicCssFromStrapi as $cssStyle)
        {!! markdownToHTML($cssStyle, null, $additional = ['isfontSizeEnabled' => true]) !!}
    @endforeach
</head>
<body class="bg-gray-100 text-gray-900">
    <x-loader />

    <!-- START:: Toast message error -->
        @if(session()->has('error'))
            <script> $(function() { showToastMessage({message: "{{ session()->get('error') }}"}) }) </script>
        @endif

        <!-- Toast message success -->
        @if(session()->has('success'))
            <script> $(function() { showToastMessage({message: "{{ session()->get('success') }}"}) }) </script>
        @endif
    <!-- END -->

    <main class="main" id="top">
        <!-- Page Header Blade Component -->
        @if ($hasHeader)
            <x-layouts.header />
        @endif

        <x-toast />
        
        {{ $slot }}

        <!-- Page Footer Blade Component -->
        @if ($hasFooter)
            <x-layouts.footer />
        @endif
    </main>

    <!-- Swiper Slider -->
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

    <script>
        $(function() {
            var swiper = new Swiper(".mySwiper", {
            spaceBetween: 30,
            centeredSlides: true,
            autoplay: {
                delay: 2500,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            });
        })
    </script>

    <script>
        $(function() {
            $(".date-picker").flatpickr({});
            $(".time-picker").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                // time_24hr: true
            });

            if (window.matchMedia("(max-width: 991px)").matches) {
                $("#header-on-boarding a").removeClass("theme-gradient-btn");
                $("#header-contact-us a").removeClass("theme-default-outline-btn");
            } else {
                $("#header-on-boarding > a").addClass("theme-gradient-btn");
                $("#header-contact-us a").addClass("theme-default-outline-btn");
            }
        })
    </script>

    <!-- Add dynamic scripts -->
    @stack('scripts')

    <!-- Add dynamic script from STRAPI CRM -->
    @php $dynamicScriptFromStrapi = getGlobalEntity('dynamic_embedded_script_', $searchInSubstring = true); @endphp

    @foreach($dynamicScriptFromStrapi as $script)
        {!! markdownToHTML($script) !!}
    @endforeach
</body>
</html>