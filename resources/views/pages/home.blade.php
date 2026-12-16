<x-layouts.index>
    <!-- All meta deatils: Specific Home Page-->
    @php $metaDetails = getGlobalEntity('site_meta_', $searchInSubstring = true); @endphp

    <!-- SEO -->
    <x-seo.index
        :seo="[
                'metaTitle' => ! empty($metaDetails['site_meta_title']) ? $metaDetails['site_meta_title']['value'] ?? '' : '',
                'metaDescription' => ! empty($metaDetails['site_meta_description']) ? $metaDetails['site_meta_description']['value'] ?? '' : '',
                'metaKeywords' => ! empty($metaDetails['site_meta_keywords']) ? $metaDetails['site_meta_keywords']['value'] ?? '' : '',
            ]"
    />

    @php
        $topBanners = [];

        if(! empty($homePage['articles'] ?? [])) {
            foreach($homePage['articles'] as $article) {
                $filteredBlock = array_filter($article['blocks'], function($block) {
                    return $block['__component'] == 'shared.slider-wrapper' && $block['isTopSlider'];
                });

                $topBanners = array_merge($topBanners, $filteredBlock);
            }
        }
    @endphp

    @once
        @push('styles')
        <style>
             
        </style>
        @endpush
    @endonce

    <!-- Top Banners -->
    @if (! empty($topBanners))
        <section class="mt-5 mt-lg-0">
            <div class="swiper mySwiper {{ empty($topBanners[0]['sliderCSSClasses']) ? '' : $topBanners[0]['sliderCSSClasses'] }}"
                style="{{ empty($topBanners[0]['sliderStyleCss']) ? '' : $topBanners[0]['sliderStyleCss'] }}"
            >
                <div class="swiper-wrapper">
                    @foreach($topBanners[0]['files'] as $banner)
                        <div class="swiper-slide">
                            <div style="background-image: url('{{ env("API_BASE_URL") . $banner["url"] }}')"></div>
                        </div>
                    @endforeach
                </div>
                <div class="swiper-button-next"></div>
                <div class="swiper-button-prev"></div>
                <div class="swiper-pagination"></div>
            </div>
        </section>
    @endif

    <!-- Render multiple articles -->
    <section class="{{ empty($topBanners) ?  'mt-5 mt-lg-0 pt-4' : 'mt-2'}}">
        @if (! empty($homePage['articles']))
            @foreach($homePage['articles'] as $article)
                <div class="container">
                    @if (! empty($article))
                    <div class="row dynamic-content">
                        @foreach($article['blocks'] as $block)
                            @php $column = getColumnInDigit($block['renderBlock']['value']) @endphp

                            <div
                                class="col-md-{{ $column }} {{ ! empty($block['renderBlock']['htmlCSSClasses']) ? $block['renderBlock']['htmlCSSClasses'] : '' }} {{ ! empty($block['renderBlock']['margin']) ? $block['renderBlock']['margin'] : '' }} {{ ! empty($block['renderBlock']['padding']) ? $block['renderBlock']['padding'] : '' }}"
                                style="{{ ! empty($block['renderBlock']['styleCSS']) ? $block['renderBlock']['styleCSS'] : '' }}; {{ ! empty($block['renderBlock']['fontSize']) ? $block['renderBlock']['fontSize'] : '' }}"
                            >
                                @if (in_array($block['__component'], [
                                    'shared.rich-text-markdown-wrapper', 
                                    'shared.advanced-html-editor-wrapper', 
                                    'shared.advanced-markdown-editor-wrapper', 
                                    'shared.simple-markdown-editor-wrapper'
                                ]))
                                    {!! markdownToHTML($block['body']) !!}
                                @elseif ($block['__component'] === 'shared.media-wrapper')
                                    <div class="w-full md:w-2/5">
                                        <div>
                                            <img src="{{ env('API_BASE_URL') .  $block['file']['url'] }}" style="width:100%;">
                                        </div>
                                    </div>
                                @elseif ($block['__component'] === 'shared.action-btn-wrapper')
                                    @php
                                        $actionLink = "javascript:void(0)";

                                        if (! empty($block['link'])) {
                                            $actionLink = $block['link'];
                                        } else if (! empty($block['article'])) {
                                            $actionLink = route('blog_or_page', $block['article']['slug']);
                                        }
                                        
                                    @endphp

                                    <a href="{{ $actionLink }}" class="btn btn-subscribe text-white"> {{ $block['name'] }} </a>
                                @elseif ($block['__component'] === 'shared.slider-wrapper' && ! ($block['isTopSlider'] ?? false))
                                    <div class="swiper mySwiper {{ empty($block['sliderCSSClasses']) ? '' : $block['sliderCSSClasses'] }}"
                                        style="{{ empty($block['sliderStyleCss']) ? '' : $block['sliderStyleCss'] }}"
                                    >
                                        <div class="swiper-wrapper">
                                            @foreach($block['files'] as $banner)
                                                <div class="swiper-slide">
                                                    <div style="background-image: url('{{ env("API_BASE_URL") . $banner["url"] }}')"></div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="swiper-button-next"></div>
                                        <div class="swiper-button-prev"></div>
                                        <div class="swiper-pagination"></div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                    @else
                        <div class="row justify-content-center">
                            <p>Not found</p>
                        </div>
                    @endif
                </div>
            @endforeach
        @endif
    </section>
</x-layouts.index>