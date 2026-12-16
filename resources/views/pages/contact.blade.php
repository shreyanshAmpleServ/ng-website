<x-layouts.index>
    <!-- Title -->
    <x-slot name="title">
        Contact US
    </x-slot>
    
    <!-- All company deatils -->
    @php $companyDetails = getGlobalEntity('company_', $searchInSubstring = true); @endphp
     
    <!-- SEO -->
    <x-seo.index
        :hasDefaultSchema="false"
        :seo="[
                'metaTitle' => 'Contact US',
                'metaDescription' => 'Contact US',
                'metaKeywords' => '',
            ]"
    >
        <x-seo.contact />
    </x-seo.index>

    @once
        @push('styles')
            <style>
                #phone-form-group > div{
                    width:100%;
                }
                #phone-form-group > div button{
                    background-color: rgb(245 245 245 / 1) !important;
                    padding: 0px 5px;
                }

                #phone-form-group .iti__selected-country-primary:hover{
                    background: none !important;
                }
            </style>
            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/css/intlTelInput.css">
        @endpush
    @endonce

    <section class="section-padding mt-3 mt-lg-0">
        <div class="container">
            <div class="row justify-content-center">
                @php $details = getGlobalEntity('contact_form_company_', $searchInSubString = true); @endphp

                <div class="col-12 col-md-7">
                    <div class="text-center" sstyle="margin-bottom: -7px;">
                        <h2 class="h1 c-text-25 c-text-md-35" style="color:#d90647;">Contact Us</h2>
                        <br>
                    </div>
                    
                    <div class="form-container ">
                        <form class="form-horizontal" id="contact-form">
                            @csrf
                            <div class="form-group">
                                <input type="text" class="form-control disable-focus" placeholder="Name" name="name" id="name">
                            </div>

                            <div class="form-group">
                                <input type="text" class="form-control disable-focus" placeholder="Company name" name="company" id="company">
                            </div>

                            <div class="form-group" >
                                <div class="d-flex">
                                    <div id="phone-form-group" class="col-9 pl-0">
                                        <input type="text" class="form-control telephone-dropdown disable-focus" placeholder="Phone Number" name="phone" id="phone" style="padding-left: 63px;">
                                    </div>

                                    <input type="text" class="form-control col-3 disable-focus" name="extension" id="extension" style="width:29%" placeholder="Extension">
                                </div>

                                <div id="error-phone-container"></div>
                            </div>

                            <div class="form-group">
                                <input type="email" class="form-control disable-focus" placeholder="Email Address" name="email" id="email">
                            </div>

                            @php $helpOptions = getGlobalEntity('contact_form_help_options') @endphp
                            
                            <div class="form-group">
                                <select type="help" class="form-control disable-focus" name="help" id="help" style="color:#6c757d;height:50px;padding-right:5px">
                                    <option value="" selected disabled style="background: #b2b6bbe3; color:white"> How can we help ?</option>

                                    @foreach(explode("\n", $helpOptions['value']) as $option)
                                        @if (empty($option)) @continue @endif

                                        <option value="{{ $option }}">{{ ucwords($option) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group">
                                <textarea name="message" id="message" class="form-control disable-focus" placeholder="Message" cols="5" rows="5"></textarea>
                            </div>

                            <button type="submit" class="btn signup theme-gradient-btn" style="width:180px">Submit</button>
                        </form>
                    </div>
                </div>

                @if (! empty($details))
                    <div class="col-12 mt-lg-4 pt-5 col-md-3">
                        @foreach($details as $detail)
                        <div
                            class="{{ ! empty($detail['htmlCSSClasses']) ? $detail['htmlCSSClasses'] : '' }}"
                            style="{{ ! empty($detail['styleCSS']) ? $detail['styleCSS'] : '' }}"
                        >
                            <h3>{{ $detail['label'] }}</h3>
                            
                            <div>
                                {!! markdownToHTML($detail) !!}
                            </div>
                        </div>
                        @endforeach
                    </div>
                @endif
            </div>
    </section>

    @once
        @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/intlTelInput.min.js"></script>
            <script>
                const errorMap = ["Invalid number", "Invalid country code", "Too short", "Too long", "Invalid number"];

                const iti = intlTelInput(document.querySelector("#phone"), {
                    loadUtils: () => import("https://cdn.jsdelivr.net/npm/intl-tel-input@25.3.1/build/js/utils.js"),
                    initialCountry: "in",
                });

                let successClosure = async (e) => {
                    e.preventDefault();

                    const countryData = iti.getSelectedCountryData();

                    if (! isValidPhone()) {
                        return;
                    }

                    if (!!! countryData?.dialCode) {
                        $('#error-phone-container').html(`<div class="just-validate-error-label" style="color: rgb(184, 17, 17);">Please select phone dial code</div>`);
                        return;
                    }

                    await ajaxRequest('{{ route("store_contact_form") }}', '#contact-form', {
                        name: $("#contact-form #name").val(),
                        email: $("#contact-form #email").val(),
                        phone: countryData.dialCode + $("#contact-form #phone").val().replace(/\W/g, ''),
                        code: countryData.dialCode,
                        company: $("#contact-form #company").val(),
                        extension: $("#contact-form #extension").val(),
                        help: $("#contact-form #help").val(),
                        message: $("#contact-form #message").val(),
                        _token: $("#contact-form input[name='_token']").val()
                    }, 'POST');
                }

                initilizeValidation('#contact-form', {
                    "#name": [{rule: 'required'}],
                    "#company": [{rule: 'required'}],
                    "#help": [{rule: 'required'}],
                    "#email": [{rule: 'required'}, {rule: 'email'}],
                    "#phone": [{rule: 'required'}, {rule: 'custom', value: { errorsContainer: '#error-phone-container' }}],
                    "#message": [{rule: 'required'}, {rule: 'maxLength', value: 2000}],
                }, { successClosure:  successClosure});

                $('#phone').on('input', function() {
                    isValidPhone();
                })

                function isValidPhone() {
                    const phoneValue =  $("#contact-form #phone").val().replace(/\W/g, '');
                    console.log(phoneValue);
                    $('#error-phone-container').text('');

                    if (!(/\d/.test(phoneValue))) {
                        $('#error-phone-container').html(`<div class="just-validate-error-label" style="color: rgb(184, 17, 17);">Invalid format found</div>`);

                        // $("#error-phone-container").get(0).scrollIntoView({ block: 'nearest' });

                        return false;
                    }

                    return true;
                }
            </script>
        @endpush
    @endonce
</x-layouts.index>