var templates = templates || {};

// Envia o token CSRF em toda chamada AJAX (o Laravel moderno exige token
// em todo POST/PUT/DELETE do grupo web; o legado não enviava nenhum).
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
});

$(function(){
    if($('script#alert_box').length>0) {
        templates.alert_box = _.template($('script#alert_box').html());
    }    
});

var ajaxHelper = (function(){

    var DEFAULT_ERROR = 'Something went wrong. Please try again.';

    function errorMessage(xhr) {
        try {
            var body = JSON.parse(xhr.responseText);
            if (body && body.message) {
                return body.message;
            }
        } catch (e) {
        }
        return DEFAULT_ERROR;
    }

    function showAlert(target, type, message) {
        $(target).prepend(templates.alert_box({ type: type, message: message }));
    }

    function request(options) {
        var settings = $.extend({}, options),
            loading = settings.loading,
            alertTarget = settings.alertTarget,
            onBeforeSend = settings.beforeSend,
            onComplete = settings.complete,
            onError = settings.error;

        delete settings.loading;
        delete settings.alertTarget;

        // Primeiro: se devolver false, o jQuery 1.9.1 aborta sem chamar error/complete.
        settings.beforeSend = function() {
            if (onBeforeSend && onBeforeSend.apply(this, arguments) === false) {
                return false;
            }
            if (loading) {
                $(loading).css({ 'opacity': 0.4 });
            }
        };

        settings.complete = function() {
            if (loading) {
                $(loading).css({ 'opacity': 1.0 });
            }
            if (onComplete) {
                onComplete.apply(this, arguments);
            }
        };

        settings.error = function(xhr, status) {
            if (alertTarget && status !== 'abort') {
                showAlert(alertTarget, 'danger', errorMessage(xhr));
            }
            if (onError) {
                onError.apply(this, arguments);
            }
        };

        return $.ajax(settings);
    }

    return {
        request: request,
        errorMessage: errorMessage,
        showAlert: showAlert
    };
})();
