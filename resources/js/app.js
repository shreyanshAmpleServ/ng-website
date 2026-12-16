import '../plugins/qs.js';
// import '../plugins/marked.js';
import '../plugins/jquery.js';
import '../plugins/webslidemenu.js';
import '../plugins/html-to-pdf.js';
import '../plugins/just-validate.js';
import '../plugins/toast.js';
import 'bootstrap/dist/js/bootstrap.min.js';
import '../plugins/flat-picker.js';

/**
 * Register event for selecting dropdown by arrrow up and down.
 */
window.registerKeydownEventForSelectedDropdown = function(searchId) {
    $(`#${searchId}`).on('keydown', function(e) {
        let dropdownId = $(this).attr('event-dropdownId');

        let attributes = JSON.parse($(this).attr('event-attribute') ?? null);

        if (e.key == 'ArrowDown') {
            attributes.selectIndex = (attributes.selectIndex + 1) % attributes.recordsLength;
        } else if (e.key == 'ArrowUp') {
            if ((attributes.selectIndex - 1) < 0) {
                attributes.selectIndex = attributes.recordsLength - 1;
            } else {
                attributes.selectIndex = (attributes.selectIndex - 1) % attributes.recordsLength;
            }
        } else if(e.key == 'Enter') {
            $(`#${dropdownId}`).children(`li[index=${attributes.selectIndex}]`).get(0).click();

            return;
        }

        if (attributes) {
            $(`#${dropdownId}`).children('li').removeClass('selected-arrow-dropdown-hover');

            let targetElement = $(`#${dropdownId}`).children(`li[index=${attributes.selectIndex}]`);
    
            targetElement.addClass('selected-arrow-dropdown-hover');
    
            if (targetElement.length) {
                targetElement.get(0).scrollIntoView({ block: 'nearest' });
            }
    
            $(this).attr('event-attribute', JSON.stringify(attributes));
        }
    });

    console.log(`Keydown event has been registered for search id: ${searchId} `);
}

/**
 * Create ajax request.
 */
window.ajaxRequest = function(url, formId, data, method="GET", {
    onSuccess = (response) => {},
    onError = (error) => {},
    onComplete = (complete) => {},
    successMessage = 'Request has been sent',
    errorMessage = '',
    isSuccessToastAllow = true
} = {}) {
    $(".delete-tags").remove();
    
    $(`${formId} input[type='submit'], ${formId} button[type='submit']`).attr('disabled', true);
    $(`${formId} input[type='submit'], ${formId} button[type='submit']`).css('cursor', 'not-allowed');

    $.ajax({
        url: url,
        data: data,
        type: method,
        success: function(response) {
            // $(formId).get(0).reset();

            if (isSuccessToastAllow) {
                showToastMessage({message: successMessage });
            }
            
            // Success Closure
            onSuccess(response);
        },

        complete: function(complete) {
            $(`${formId} input[type='submit'], ${formId} button[type='submit']`).attr('disabled', false);
            $(`${formId} input[type='submit'], ${formId} button[type='submit']`).css('cursor', 'pointer');

            // Request complete Closure
            onComplete(complete);
        },

        error: function(error) {
            console.log("error", error);
            // console.log(error.status);
            if (error.status == 422) {
                
                // console.log(error?.responseJSON?.errors, !! error?.responseJSON?.errors);
                // This is laravel errors
                if (!! error?.responseJSON?.errors) {
                    for (const [field, messages] of Object.entries(error?.responseJSON?.errors ?? [])) {
                        $(`${formId} #${field}`).after(`<p style="color: rgb(184, 17, 17);" class="delete-tags"> ${messages[0]} </p>`);
                    }

                    return;
                }

                // This is strapi errors
                let errorMessages = error?.responseJSON?.details || {"errors": []};

                // console.log(errorMessages, errorMessages.length);
                
                if (errorMessages.errors.length) {
                    errorMessages.errors.forEach(errorMsg => {
                        $(`${formId} #${errorMsg.path[0]}`).after(`<p style="color: rgb(184, 17, 17);" class="delete-tags"> ${errorMsg.message} </p>`);
                    });
                } else {
                    showToastMessage({message: error?.responseJSON?.error || error?.responseJSON?.message, type: 'error'});
                }

                // showToastMessage({message: errorMessage, type: 'error'});
            }

            // Error Closure
            onError(error);
        }
    });
}

// Initlize `JustValidation`
window.initilizeValidation = function(formId, validations, {successClosure = function() {}, errorClosure = function() {}}) {
    let initValidation = new JustValidation(`${formId}`, {
        validateBeforeSubmitting: true,
    });

    // Loop all validations
    for (const [fieldId, fieldValidations] of Object.entries(validations)) {
        const custom = fieldValidations.find(function(validation){
            return validation['rule'] === 'custom'
        });

        // Add field validations
        initValidation.addField(fieldId, fieldValidations.filter(function(validation){
            return validation['rule'] != 'custom'
        }), custom?.value ?? {});
    }

    initValidation.onSuccess(successClosure);

    return initValidation;
}

/**
 * Loader
 */
window.toggleLoader = function () {
    $("body").toggleClass("overflow-hidden");
    $("#loader-overlay").toggleClass("loader-overlay");
    $(".loader-parent div").toggleClass("loader");

    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

