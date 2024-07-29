$(function(){
    $(".review-image-modal").fancybox({
        buttons: [
            "zoom",
            "fullScreen",
            "download",
            "thumbs",
            "close"
        ]
    });
});


var spinStart = function(button) {
    button.prop('disabled', true);
    if (!button.find('.button-loader').length){
        button.html('<div class="button-loader"></div>' + button.html());
    }
};

var spinStop= function(button) {
    button.prop('disabled', false);
    button.find('.button-loader').remove();
};

var cl = function(obj){
    console.log(obj);
}


