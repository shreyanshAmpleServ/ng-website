<x-layouts.index>
    @php $bookingFormEntities = getGlobalEntity('booking_form_', $searchInSubString = true) @endphp

    <!-- Title -->
    <x-slot name="metaTitle">
        {!! markdownToHTML($bookingFormEntities['booking_form_main_title'], 'Booking - Demo') !!}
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
                {!! markdownToHTML($bookingFormEntities['booking_form_left_title'] ?? []) !!}

                <!-- Left: Subtitle -->
                {!! markdownToHTML($bookingFormEntities['booking_form_left_subtitle'] ?? []) !!}

                @if(! empty($bookingFormEntities['booking_form_featured_image']) && ! empty($bookingFormEntities['booking_form_featured_image']['singleMedia']))
                    <img src="{{ env('API_BASE_URL') . ($bookingFormEntities['booking_form_featured_image']['singleMedia']['url']) }}" alt="Illustration" class="img-fluid my-3">
                @endif

                @php $bookingFormLeftIcons = getGlobalEntity('booking_form_left_icons_', $searchInSubString = true) @endphp

                <!-- Icons -->
                <div class="row text-center">
                    @foreach($bookingFormLeftIcons ?? [] as $icons)
                        <div class="col-6 icon-box">
                            <div class="icon-circle">
                                {!! markdownToHTML($icons) !!}
                            </div>
                            <p class="mb-0">{{ $icons['label'] }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
            <!-- Right Side Form -->
            <div class="col-md-6 form-section">
                <form id="booking-form" method="POST">
                    @csrf()

                    <div class="pt-8 text-center">
                        <img src="{{ getCompanyLogoUrl() }}" style=" width: 100px; margin-bottom: 10px;">
                    </div>

                    <!-- Right: Title -->
                    {!! markdownToHTML($bookingFormEntities['booking_form_right_title'] ?? []) !!}
                   
                    <!-- Right: Subtitle -->
                    {!! markdownToHTML($bookingFormEntities['booking_form_right_subtitle'] ?? []) !!}

                    <div class="row">
                        <div class="mb-3 col-12 ">
                            <input type="text" name="name" id="name" class="form-control disable-focus" placeholder="Full Name">
                        </div>
                    </div>
                    <div class="mb-3">
                        <input type="email" name="email" id="email" class="form-control disable-focus" placeholder="Work Email@">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="company_name" id="company_name" class="form-control disable-focus" placeholder="Company Name">
                    </div>
                    <div class="mb-3">
                        <input type="text" name="phone_number" id="phone_number" class="form-control disable-focus" placeholder="Phone Number">
                    </div>
                    <div class="mb-3">
                        <select class="form-control disable-focus h-100" name="industry" id="industry">
                            <option selected>Select your industry.</option>
                            <option>Construction & Materials</option>
                            <option>Transportation & Logistics</option>
                            <option>Education</option>
                            <option>Food & Beverage</option>
                            <option>Government</option>
                            <option>Health Care</option>
                            <option>Nonprofit</option>
                            <option>Retail</option>
                            <option>Trucking</option>
                            <option>Other</option>
                        </select>
                    </div>

                    <div class="mb-3" id="other_industry">
                        <input type="text" name="other_industry_option" id="other_industry_option" class="form-control disable-focus" placeholder="Other industry">
                    </div>

                   <!-- From Uiverse.io by guilhermeyohan --> 

                    <div class="form-toggle mb-3">
                        <label>Transport Management <div class="form-switch">
                                <input class="" name="transport_management" id="transport_management" type="checkbox" value="1">
                                <label for="transport_management"></label>
                            </div>
                        </label>
                        <label>Clearing &amp; Forwarding Management <div class="form-switch">
                                <input class="yep" name="clearing_and_forwarding_management" id="clearing_and_forwarding_management" type="checkbox">
                                <label for="clearing_and_forwarding_management"></label>
                            </div>
                        </label>
                        <label>CFS <div class="form-switch">
                                <input class="" name="cfs_management" id="cfs_management" type="checkbox">
                                <label for="cfs_management"></label>
                            </div>
                        </label>
                        <label>ICD <div class="form-switch">
                                <input class="" name="icd_management" id="icd_management" type="checkbox">
                                <label for="icd_management"></label>
                            </div>
                        </label>
                        <label>WMS Warehouse Management <div class="form-switch">
                                <input class="" name="wms_warehouse_management" id="wms_warehouse_management" type="checkbox">
                                <label for="wms_warehouse_management"></label>
                            </div>
                        </label>
                    </div>

                    <x-flat-picker.date 
                        label="Preferred Demo Date"
                    />

                    <x-flat-picker.time 
                        label="Preferred Time"
                    />

                    <div class="mb-2">
                        <label for="remark" class="form-label">Remark</label>
                        <textarea class="form-control disable-focus" id="remark" name="remark" rows="3" placeholder="Enter your remark here..."></textarea>
                    </div>

                    <button type="submit" class="btn signup theme-gradient-btn mt-2" style="width:180px">Request Demo</button>
                </form>
            </div>
        </div>
    </div>

    @once
    @push('scripts')
    <script>
        $(function() {
            $("#other_industry").hide();
        });

        let successClosure = async (e) => {
            // alert('This form in maintance mode.');
            // return;
            // consol.log();
            e.preventDefault();

            let industry = $("#booking-form #industry").val();

            await ajaxRequest('{{ route("store_booking") }}', '#booking-form', {
                name: $("#booking-form #name").val(),
                email: $("#booking-form #email").val(),
                company_name: $("#booking-form #company_name").val(),
                phone_number: $("#booking-form #phone_number").val(),
                industry: (industry == 'Other' ? $("#booking-form #other_industry_option").val() : industry),
                managements: $("#booking-form input[type='managements[*]']").val(),
                date: $("#booking-form #date").val(),
                time: $("#booking-form #time").val(),
                transport_management: $("#booking-form #transport_management").prop('checked'),
                clearing_and_forwarding_management: $("#booking-form #clearing_and_forwarding_management").prop('checked'),
                cfs_management: $("#booking-form #cfs_management").prop('checked'),
                icd_management: $("#booking-form #icd_management").prop('checked'),
                wms_warehouse_management: $("#booking-form #wms_warehouse_management").prop('checked'),
                remark: $("#booking-form #remark").val(),
                _token: $("#booking-form input[name='_token']").val()
            }, 'POST', {
                isSuccessToastAllow: false,

                onSuccess: (response) => {
                    window.location.href = "{{ route('success_booking') }}";

                    $("#other_industry").hide();
                }
            });
        }

        let validationInstance = initilizeValidation('#booking-form', {
            "#name": [{rule: 'required'}],
            "#company_name": [{rule: 'required'}],
            "#phone_number": [{rule: 'required'}, {rule: 'integer'}],
            "#email": [{rule: 'required'}, {rule: 'email'}],
            "#time": [{rule: 'required'}],
            "#date": [{rule: 'required'}],
            "#remark": [{rule: 'required'}],
            "#industry": [{rule: 'required'}],
        }, {
            successClosure: successClosure
        });

        $("#industry").change(function() {
            if ($(this).val() == 'Other') {
                $("#other_industry").show();

                validationInstance.addField("#other_industry_option", [{rule: 'required'}]);
                return;
            }

            validationInstance.removeField('#other_industry_option');
            $("#other_industry").hide();
        });
    </script>
    @endpush
    @endonce
</x-layouts.index>