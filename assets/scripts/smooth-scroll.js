// Плавный скролл
jQuery(document).ready(function($) {
    $(".scrollto").click(function(event){     
        event.preventDefault();
        $('html,body').animate({scrollTop:$(this.hash).offset().top}, 500);
    });
});