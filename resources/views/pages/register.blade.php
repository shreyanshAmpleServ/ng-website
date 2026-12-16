<x-layouts.index>
    @php $registerFormEntities = getGlobalEntity('register_form_', $searchInSubString = true) @endphp

    <!-- Title -->
    <x-slot name="metaTitle">
        {!! markdownToHTML($registerFormEntities['register_form_main_title'] ?? [], 'Start Free Trial - Demo') !!}
    </x-slot>

    @once
    @push('styles')
        <style>
            body {
                background: #f9f9f9;
                font-family: 'Segoe UI', sans-serif;
            }

            .form-section {
                background: white;
                border-radius: 10px;
                padding: 30px;
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            }

            .switch-label {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }

            .left-section {
                background: #f7fbfd;
                padding: 30px;
                border-radius: 10px;
            }

            .feature-icon {
                width: 50px;
                height: 50px;
            }

            .icon-box {
                text-align: center;
                padding: 15px;
            }

            .icon-circle {
                width: 60px;
                height: 60px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                background-color: #0d6efd;
                border-radius: 50%;
                box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
                margin-bottom: 10px;
            }

            .icon-circle i, .icon-circle svg {
                font-size: 24px !important;
                color: white;
            }

            .form-toggle label {
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
        </style>
    @endpush
    @endonce

    <div class="container py-5">
        <div class="row g-4">
            <!-- Left Side -->
            <div class="col-md-6 left-section">
                <!-- Left: Title -->
                {!! markdownToHTML($registerFormEntities['register_form_left_title'] ?? []) !!}

                <!-- Left: Subtitle -->
                {!! markdownToHTML($registerFormEntities['register_form_left_subtitle'] ?? []) !!}

                @if(! empty($registerFormEntities['register_form_featured_image']) && ! empty($registerFormEntities['register_form_featured_image']['singleMedia']))
                    <img src="{{ env('API_BASE_URL') . ($registerFormEntities['register_form_featured_image']['singleMedia']['url']) }}" alt="Illustration" class="img-fluid my-3">
                @endif

                @php $bookingFormLeftIcons = getGlobalEntity('register_form_left_icons_', $searchInSubString = true) @endphp
            </div>
            <!-- Right Side Form -->
            <div class="col-md-6 form-section">
                <form id="register-form" method="POST">
                    @csrf()

                    <div class="pt-8 text-center">
                        <img src="{{ getCompanyLogoUrl() }}" style=" width: 100px; margin-bottom: 10px;">
                    </div>

                    <!-- Right: Title -->
                    {!! markdownToHTML($registerFormEntities['register_form_right_title'] ?? []) !!}
                   
                    <!-- Right: Subtitle -->
                    {!! markdownToHTML($registerFormEntities['register_form_right_subtitle'] ?? []) !!}

                    <div class="row">
                        <div class="mb-3 col-12 ">
                            <input type="text" name="username" id="username" class="form-control disable-focus" placeholder="Name">
                        </div>
                    </div>

                    <div class="mb-3">
                        <input type="email" name="email" id="email" class="form-control disable-focus" placeholder="Email">
                    </div>

                    <div class="mb-3">
                        <input type="text" name="password" id="password" class="form-control disable-focus" placeholder="Password">
                    </div>

                    <div class="align-items-center flex flex-col gap-2">
                        <button type="submit" class="btn signup theme-gradient-btn mt-2"> Start Free Trial </button>
                        
                        <div class="flex items-center" style="width: 250px;">
                            <hr class="flex-grow border-t border-gray-100" style="width: 100%;">
                            <span class="mx-4 text-sm text-gray-400">or</span>
                            <hr class="flex-grow border-t border-gray-100" style="width: 100%;">
                        </div>

                        <div>
                            @php $ssoUrls = getGlobalEntity('sso_url_', $searchInSubString = true) @endphp

                            <a href="{{
                                empty($ssoUrls['sso_url_google'])
                                    ? route('redirect_to_provider')
                                    : (
                                        empty($ssoUrls['sso_url_google']['value']) ? route('redirect_to_provider') : $ssoUrls['sso_url_google']['value']
                                    )
                            }}" class="border border-1 pb-2 pt-2 px-2 py-1 rounded link gap-2 default-hover" 
                                style="border: none; height:44px;border-radius:50%;cursor:pointer"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="30" height="30" viewBox="0 0 48 48">
                                    <path fill="#FFC107" d="M43.611,20.083H42V20H24v8h11.303c-1.649,4.657-6.08,8-11.303,8c-6.627,0-12-5.373-12-12c0-6.627,5.373-12,12-12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C12.955,4,4,12.955,4,24c0,11.045,8.955,20,20,20c11.045,0,20-8.955,20-20C44,22.659,43.862,21.35,43.611,20.083z"></path><path fill="#FF3D00" d="M6.306,14.691l6.571,4.819C14.655,15.108,18.961,12,24,12c3.059,0,5.842,1.154,7.961,3.039l5.657-5.657C34.046,6.053,29.268,4,24,4C16.318,4,9.656,8.337,6.306,14.691z"></path><path fill="#4CAF50" d="M24,44c5.166,0,9.86-1.977,13.409-5.192l-6.19-5.238C29.211,35.091,26.715,36,24,36c-5.202,0-9.619-3.317-11.283-7.946l-6.522,5.025C9.505,39.556,16.227,44,24,44z"></path><path fill="#1976D2" d="M43.611,20.083H42V20H24v8h11.303c-0.792,2.237-2.231,4.166-4.087,5.571c0.001-0.001,0.002-0.001,0.003-0.002l6.19,5.238C36.971,39.205,44,34,44,24C44,22.659,43.862,21.35,43.611,20.083z"></path>
                                </svg>
                                <span> Sign up with Google</span>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @once
    @push('scripts')
    <script>
        let successClosure = async (e) => {
            e.preventDefault();

            await ajaxRequest('{{ route("store_register") }}', '#register-form', {
                username: $("#register-form #username").val(),
                email: $("#register-form #email").val(),
                password: $("#register-form #password").val(),
                _token: $("#register-form input[name='_token']").val()
            }, 'POST', {
                isSuccessToastAllow: false,
                onSuccess: (response) => {
                    window.location.href = "{{ route('success_register') }}";
                }
            });
        }

        initilizeValidation('#register-form', {
            "#username": [{rule: 'required'},  {
                rule: 'maxLength',
                value: 15,
            }], 
            "#password": [{rule: 'required'}],
            "#email": [{rule: 'required'}, {rule: 'email'}],
        }, {
            successClosure: successClosure
        });
    </script>
    @endpush
    @endonce
</x-layouts.index>