/**
 * Show toast messages
 */
window.showToastMessage = function({message = '', type = "success"}) {
    let data = '';

    if (!!! message) {
        message = `Operation get ${type}`;
    }

    // <b class="text-capitalize">${type} :</b> ${message}
    data+= `<div class="alert ${type == 'success' ? 'alert-success' : 'alert-danger'}" role="alert" style="padding: 6px 3px 9px 12px;">
        ${icon(type)} ${message}

        <button onclick="$(this).parent().remove()" type="button" class="border-0 bg-transparent" style="font-size:20px">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>`;

    // This `toast-message-container` is `toast` component id which is rendered on page loading then inserting message.
    $("#toast-message-container").html(data);
}

/**
 * Return icon base on toast message type.
 */
function icon(type) {
   return {
        "success": `<i class="fas fa-check-circle"></i>`,
        "error": `<i class="fas fa-exclamation-circle"></i>`,
    }[type];
}