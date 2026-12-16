<x-layouts.index>
    <!-- SEO -->
    <x-seo.index
        :hasDefaultSchema="false"
        :seo="[
                'metaTitle' => 'FAQ | Frequently Asked Question',
                'metaDescription' => 'FAQ | Frequently Asked Question',
                'metaKeywords' => '',
            ]"
    >
        <x-seo.faq :faqs="$faqs" />
    </x-seo.index>

    <section class="section-padding mt-3 mt-lg-0">
        <div class="container">
            <div class="row ">
                <div class="col-sm-12 mb-4 text-center" style="">
                    <p><span style="color: var(--brand);" class="h1 c-text-25 c-text-md-35"> Frequently Asked Questions - FAQs </span></p>
                </div>

                @if (!empty($faqs))
                    @foreach($faqs as $faq)
                        <div class="col-12" >
                        <div class="row justify-content-center" style="padding-right: 15px; padding-left: 15px;">
                                <div class="faq">
                                    <div class="d-flex justify-content-between pb-2">
                                        <h4 style="font-size: 1.5rem; font-weight: 500;" class="text-dark">
                                            {{ $faq['name'] }}
                                        </h4>

                                        <button
                                            class="toggleFaqs disable-focus"
                                            style="border: none;width: 26px;height: 26px;border-radius: 50%;font-weight: bold;line-height: 0;    color: #6e6464;border: 2px solid #b1abab;    align-self: center;cursor:pointer"

                                        >+</button>
                                    </div>

                                    <div class="answer" style="display: none;margin-top: -9px;">
                                        {!! $faq['description'] !!}
                                    </div>
                                </div>
                        </div>
                        </div>
                    @endforeach
                @else
                    <div class="col-12 text-center">
                        <p class="font-weight-bold">Not found</p>
                    </div>
                @endif
            </div>
    </section>

    @once
        @push('scripts')
            <script>
                $(".toggleFaqs").on('click', function() {
                    $(this).parent().next().slideToggle();
                    
                    if ($(this).text() == '+') {
                        $(this).text('-')
                    } else {
                        $(this).text('+')
                    }
                })
            </script>
        @endpush
    @endonce

</x-layouts.index>