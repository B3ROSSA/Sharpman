// Плавный скролл
jQuery(document).ready(function($) {
    $(".scrollto").click(function(event){     
        event.preventDefault();
        $('html,body').animate({scrollTop:$(this.hash).offset().top - 83}, 500);
    });
    //$(".admin__table__btn").click(function(event){     
    //    $('html,body').animate({scrollTop:$(this.hash).offset().top - 83}, 500);
    //});
});