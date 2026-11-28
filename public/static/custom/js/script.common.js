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