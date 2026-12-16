<x-layouts.index>
    
    <!-- Title -->
    <x-slot name="metaTitle">
        On Boarding
    </x-slot>

    @once
        @push('styles')
            <style>
                .version-select-field {
                    min-width: 155px;
                }

                #on-boarding-form label {
                    font-weight: 500;color: gray;
                }
            </style>
        @endpush
    @endonce

    <section class="section-padding mt-3 mt-lg-0">
        <div class="container" style="background-color: #e5e5f7;
    opacity: 0.8;
    background-image: radial-gradient(#d90647 0.5px, transparent 0.5px), radial-gradient(#d90647 0.5px, #f2f2f8 0.5px);
    background-size: 20px 20px;
    background-position: 0 0, 10px 10px;
    padding-top: 20px;
    padding-bottom: 20px;
        border-radius: 10px;">
            <div class="row justify-content-center">
                <div class="col-12 col-md-7">
                    <div class="text-center" sstyle="margin-bottom: -7px;">
                        <h2 class="h1 c-text-25 c-text-md-35" style="color:#d90647;">On Boarding</h2>
                        <br>
                    </div>
                    
                    <div class="form-container ">
                        <form class="form-horizonta" id="on-boarding-form">
                            <input type="hidden" name="auth_token" value="{{ session()->get('on_boarding_auth_token') }}">
                            <input type="hidden" name="request_from" value="dcclogsuite">

                            <div class="form-group">
                                <label>Customer Name</label>
                                <input type="text" class="form-control disable-focus" placeholder="Enter customer name" name="name" id="name" required>
                            </div>

                            <div class="form-group">
                                <label>Logo</label>
                                <input type="file" class="form-control disable-focus" name="logo" id="logo" accept=".jpeg,.jpg,.png">
                                <span style="font-size: 10px;">Allowed: JPEG, JPG, PNG</span>
                            </div>

                            <div class="form-group">
                                <label>Customer Address</label>
                                <textarea class="form-control disable-focus" placeholder="Enter customer address" name="address" id="address" required></textarea>
                            </div>

                            <div class="form-group">
                                <label>Sub Domain</label>
                                <input type="text" class="form-control disable-focus" placeholder="Enter sub domain" name="sub_domain" id="sub_domain" required oninput="validateDomain(this.value, verify = true)">
                                <span class="text-danger" id="domain-error"></span>

                                <div class="mt-2 shimmer" id="domain-shimmer">
                                    <div style="height: 18px;"></div>
                                </div>
                            </div>

                            <div class="row ">
                                <div class="form-group col-12 col-lg-4">
                                    <label>DAL Version</label>
                                    <select class="form-control disable-focus version-select-field" name="dal_version" id="dal_version" style="height: 48px;">
                                        <option value="1.1" selected>Default</option>
                                        <option value="1.1">v1.1</option>
                                        <option value="1.0">v1.0</option>
                                    </select>
                                </div>

                                <div class="form-group col-12 col-lg-4">
                                    <label>BAL Version</label>
                                    <select class="form-control disable-focus version-select-field" name="bal_version" id="bal_version" style="height: 48px;">
                                        <option value="1.1" selected>Default</option>
                                        <option value="1.1">v1.1</option>
                                        <option value="1.0">v1.0</option>
                                    </select>
                                </div>

                                <div class="form-group col-12 col-lg-4">
                                    <label>UI Version</label>
                                    <select class="form-control disable-focus version-select-field" name="ui_version" id="ui_version" style="height: 48px;">
                                        <option value="1.1.2" selected>Default</option>
                                        <option value="1.1.2" selected>v1.1.2</option>
                                        <option value="1.1">v1.1</option>
                                        <option value="1.0">v1.0</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label>Language</label>
                                <select class="form-control disable-focus" name="lang" id="lang" style="height: 48px;">
                                    <option value="en" selected>Default</option>
                                    <option value="en">English</option>
                                </select>
                            </div>

                            <button type="submit" class="btn theme-gradient-btn" id="on-boarding-submit" style="width:180px">Submit</button>
                        </form>
                    </div>
                </div>
            </div>
    </section>

    @once
        @push('scripts')
            <script>
                $(function() {
                    $("#domain-shimmer").hide(); 
                }); 

                /**
                 * Domain verification.
                 */
                let isVerifyDomain = function (domain)
                {
                    console.log("domain: ", domain);
                    $("#domain-shimmer").show();
                    $("#domain-error").hide();

                    $(`#on-boarding-submit`).attr('disabled', true);
                    $(`#on-boarding-submit`).css('cursor', 'not-allowed');

                    return $.ajax({
                        url: "{{ env('ON_BOARDING_DOMAIN_VERIFY_URL') }}",
                        data: {
                            "sub_domain": domain
                        },
                        async:true,
                        type: "GET",
                        success: function(response) {
                            console.log(response);

                            if (! response.is_domain_found) {
                                $("#domain-error").html("<b>Domain available: </b>" + ("{{ env('ON_BOARDING_DOMAIN_URL_PREVIEW') }}").replace("sub_domain_name", domain)) + "";

                                $("#domain-error").addClass("text-success");
                                $("#domain-error").removeClass("text-danger");
                               
                                $(`#on-boarding-submit`).attr('disabled', false);
                                $(`#on-boarding-submit`).css('cursor', 'pointer');

                                return true;
                            } else {
                                $("#domain-error").text("Domain unavailable");

                                $("#domain-error").removeClass("text-success");
                                $("#domain-error").addClass("text-danger"); 

                                return false;
                            }
                        },
                        error: function(error) {
                            console.log(error);

                            return false;
                        },
                        complete: function() {
                            $("#domain-shimmer").hide();
                            $("#domain-error").show();

                            /**
                             * Sometime, user press keystroke very fast then unable to show correct verification message.
                             * 
                             * NOTE:: Here, we are cross checking domain.
                             */
                            if (domain !== $("#sub_domain").val()) {
                                $("#domain-error").text("Invalidate domain, only contains: [a-z_\\d]");

                                $("#domain-error").removeClass("text-success");
                                $("#domain-error").addClass("text-danger"); 

                                $(`#on-boarding-submit`).attr('disabled', true);
                                $(`#on-boarding-submit`).css('cursor', 'not-allowed');
                            }
                        }
                    });
                }

                /**
                 * Debouncing techniques.
                 * 
                 * NOTE: Helps reduce the number of requests triggered for each keystroke.
                 */
                let debounce = (callback, delay) => { 
                    let timeout;

                    return (...args) => {
                        clearTimeout(timeout);

                        timeout = setTimeout(() => {
                            callback(...args);
                        }, delay); 
                    }
                }

                let verifyDomain = debounce(isVerifyDomain, 450);

                /**
                 * Register on boarding users.
                 */
                $("#on-boarding-form").on('submit', function(e) {
                    e.preventDefault();

                    toggleLoader();

                    $(".delete-tags").remove();

                    if (! validateDomain($("#sub_domain").val())) {
                        toggleLoader();
                        
                        return;
                    }

                    let form = document.getElementById('on-boarding-form');
                    let formData = new FormData(form); 

                    $(`#on-boarding-submit`).attr('disabled', true);
                    $(`#on-boarding-submit`).css('cursor', 'not-allowed');

                    $.ajax({
                        url: "{{ env('ON_BOARDING_URL') }}",
                        data: formData,
                        type: "POST",
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            console.log(response);

                            showToastMessage({message: response?.message || "Request has been submitted successfully", type: 'success'});

                            window.location.href=("{{ route('on_boarding_success', ['sub-domain' => 'sub_domain_name']) }}").replace("sub_domain_name", $("#sub_domain").val());
                        },

                        complete: function(complete) {
                            $(`#on-boarding-submit`).attr('disabled', false);
                            $(`#on-boarding-submit`).css('cursor', 'pointer');

                            toggleLoader();
                        },

                        error: function(error) {
                            console.log("error", error);
                            if (error.status == 422) {
                                if (!! error?.responseJSON?.errors) {
                                    for (const [field, messages] of Object.entries(error?.responseJSON?.errors ?? [])) {
                                        $(`#on-boarding-form #${field}`).after(`<p class="text-danger delete-tags"> ${messages[0]} </p>`);
                                    }

                                    return;
                                }

                                showToastMessage({message: error?.responseJSON?.error || error?.responseJSON?.message, type: 'error'});
                            }
                        }
                    });
                });

                /**
                 * Validate domain format.
                 */
                function validateDomain(domain, verify = false) { 

                    console.log("validateDomain: ", domain);

                    if (! (/^[a-z_\d]+$/.test(domain))) {
                        console.log("validateDomain: Failed", domain); 

                        $("#domain-error").text("Invalidate domain, only contains: [a-z_\\d]");

                        $("#domain-error").removeClass("text-success");
                        $("#domain-error").addClass("text-danger");
                        return false;
                    }

                    if (verify) { 
                        verifyDomain(domain);
                    } else {
                        $("#domain-error").text("");
                    }

                    return true; 
                }
            </script>
        @endpush
    @endonce
</x-layouts.index>