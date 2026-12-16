<footer class="modern-footer"  style="background:white !important; border-top: 1px solid rgba(0, 0, 0, 0.05);padding-top: 40px; margin-top:15px">
    <div class="container footer-content pb-2">
        <div class="row g-4 mb-2">
            <!-- Company Info -->
            <div class="col-lg-4 col-md-6">
                @php $companyDetails = getGlobalEntity('company_', $searchInSubString = true); @endphp
                
                @if (! empty(getCompanyLogoUrl()))
                    <a href="{{ route('home') }}" class="footer-logo d-block mb-4 w-full" >
                        <div>
                            <img src="{{ getCompanyLogoUrl() }}" alt="" style="height:80px; max-width:150px; min-width:100px">
                        </div>
                    </a>
                @endif
                
                @if (! empty($companyDetails['company_short_description']))
                    <div> {!! markdownToHTML($companyDetails['company_short_description']['richText']) !!}</div>
                @endif

                <ul class="contact-info mb-4">
                    @if (! empty($companyDetails['company_address']))
                        <li>
                            <i class="fas fa-map-marker-alt"></i>
                            <div> {{ $companyDetails['company_address']['value'] }} </div>
                        </li>
                    @endif

                    @if (! empty($companyDetails['company_phone']))
                        <li>
                            <i class="fas fa-phone"></i>
                            <div> {{ $companyDetails['company_phone']['value'] }} </div>
                        </li>
                    @endif

                    @if (! empty($companyDetails['company_email']))
                        <li>
                            <i class="fas fa-envelope"></i>
                            <div> {{ $companyDetails['company_email']['value'] }} </div>
                        </li>
                    @endif
                </ul>
            </div>

            <!-- Quick Links -->
            <div class="col-lg-4 col-md-6">
                <h3 class="footer-title">Quick Links</h3>
                <ul class="quick-links">
                    @if (! empty(cache('quick-links')) && ! empty($quickLinkPages = cache('quick-links')['articles']))
                        @foreach($quickLinkPages ?? [] as $page)
                            <li><a href="{{ route('blog_or_page', $page['slug']) }}"> {{ $page['title'] }} </a></li>
                        @endforeach
                    @endIf

                    <li><a href="{{ route('faqs') }}"> FAQs </a></li>
                </ul>
            </div>

            <!-- Newsletter -->
            <div class="col-lg-4 col-md-12">
                <h3 class="footer-title">Stay Connected</h3>
                @php $newsletterDescription = getGlobalEntity('newsletter_description'); @endphp

                @if (! empty($newsletterDescription['richText'])) 
                    <div> {!! markdownToHTML($newsletterDescription['richText']) !!} </div>
                @endif

                <form class="mb-4" id="subscribe_newsletter" action="">
                    @csrf

                    <div class="mb-3">
                        <input type="email" 
                            id="newsletter-email" required
                            class="form-control newsletter-input"
                            placeholder="Your email address"
                            oninput="$('.delete-tags').remove()"
                        >
                    </div>

                    <button type="submit" id="newsletter-sumbit-btn" class="btn btn-subscribe text-white w-100">Subscribe Now</button>
                </form>

                <!-- Social Accounts -->
                <div class="social-links">
                    @php $socialAccounts = getGlobalEntity('social_account_', $searchInSubstring = true); @endphp

                    @foreach($socialAccounts as $account)
                        <a href="{{ $account['value'] }}" class="social-icon">
                            @if (! empty($account['singleMedia']))
                                <img src="{{ env('API_BASE_URL') . $account['singleMedia']['url'] }}" alt="" width="50px" height="50px">
                            @else 
                                {!! defaultSocialAccountIcons($account['key']) !!}
                            @endif
                        </a>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- <div class="row g-4 mb-2 pb-3"></div> -->
    </div>

    <section class="pt-3 pt-md-4 new-section">
        <div class="container">
            <div class="row">
                @foreach($headerBuildTreeResponse as $category) 
                    @if (empty($category['children']))
                        @continue
                    @endif
                    
                    <div class="col-12 col-md-6">
                        <h6 class="footer-title">{{ $category['name'] ?? '' }}</h6>

                        @php
                            $chunkSize = ceil(count($category['children']) / 2);

                            $chunkChildrenArray = array_chunk($category['children'], $chunkSize);
                        @endphp

                        <div class="row">
                            @foreach($chunkChildrenArray as $subCategory)
                                <div class="col-md-6">
                                    <ul style="margin-bottom: 0px;">
                                        @foreach($subCategory as $subSubCategory)       
                                            <li><a href="{{ route('menu', $category['slug'] . '/' . $subSubCategory['slug']) }}">{{ $subSubCategory['name'] }}</a></li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </div>

                @endforeach
            </div>
        </div>
    </section>

     <!-- Footer Bottom -->
     <div class="footer-bottom">
        <div class="container">
            @php $footerDetails = getGlobalEntity('footer_', $searchInSubString = true); @endphp

            @if (! empty($footerDetails['footer_description']))
                <div
                    class="py-4 {{ ! empty($footerDetails['footer_description']['htmlCSSClasses']) ? $footerDetails['footer_description']['htmlCSSClasses'] : '' }}"
                    style="{{ ! empty($footerDetails['footer_description']['styleCSS']) ? $footerDetails['footer_description']['styleCSS'] : '' }}"
                >
                    {!!  markdownToHTML($footerDetails['footer_description']['richText']) !!}
                </div>
            @endif
        </div>
    </div>
</footer> 

<style>
    footer .new-section {
        background-color: #f8f9fa;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        font-size: 14px;
        color: #333;
    }
 
  footer .new-section h6 {
    font-weight: 600;
    font-size: 13px;
    letter-spacing: 1px;
    text-transform: uppercase;
    margin-bottom: 15px;
  }
 
  footer .new-section ul {
    list-style: none;
    padding-left: 0;
  }
 
  footer .new-section ul li {
    margin-bottom: 8px;
  }
 
  footer .new-section ul li a {
    color: #333;
    text-decoration: none;
  }
 
  footer .new-section ul li a:hover {
    text-decoration: underline;
  }
</style>

@once                                       
    @push('scripts')
        <script>
                let newsLetterValidation = new JustValidation("#subscribe_newsletter", {
                    validateBeforeSubmitting: true,
                });

                // Add Email: Validation.
                newsLetterValidation.addField('#newsletter-email', [
                    {
                        rule: 'email'
                    }, {
                        rule: 'required'
                    }
                ]);

                // Run if validations are statisfy.
                newsLetterValidation.onSuccess(async ( e ) => {
                    e.preventDefault();

                    $("#newsletter-sumbit-btn").attr('disabled', true);

                    let email = $("#subscribe_newsletter input[type='email']").val();
                    let token = $("#subscribe_newsletter input[name='_token']").val();

                    await ajaxRequestFooter({email: email, _token: token});
                })

                function ajaxRequestFooter(data, url) {
                    $(".delete-tags").remove();

                    $.ajax({
                        url: "{{ route('subscribe_newsletter') }}",
                        data: data,
                        type: 'POST',
                        success: function(data) {
                            console.log(data);
                            $(`#subscribe_newsletter input[type="email"`).after(`<p class="delete-tags text-success"> Newsletter has been subscribed </p>`);

                            $("#subscribe_newsletter").get(0).reset();
                        },
                        
                        complete: function(complete) {
                            $("#newsletter-sumbit-btn").attr('disabled', false);
                        },

                        error: function(error) {
                            console.log(error);
                            $(`#subscribe_newsletter input[type="email"`).after(`<p class="delete-tags text-danger"> Email has been subscribed already.</p>`);
                        }
                    });
                }
        </script>
    @endpush
@endonce