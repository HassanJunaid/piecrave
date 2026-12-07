
(function ($) {
    "use strict";
    // Main Navbar
    $(".menu").addClass("list-inline");
    $(".menu-item").addClass("list-inline-item");
    $("nav ul li").css("padding", "5px");

    // Footer Navabr
    $("#menu-footer-menu").removeClass("list-inline");
    $("#menu-footer-menu li").removeClass("list-inline-item");
    $("#menu-footer-menu li").css('list-style', 'none');
    $("#menu-footer-menu li a").addClass("btn btn-link");

    // Spinner
    var spinner = function () {
        setTimeout(function () {
            if ($('#spinner').length > 0) {
                $('#spinner').removeClass('show');
            }
        }, 1);
    };
    spinner();
    
    
    // Initiate the wowjs
    new WOW().init();


    // Fixed Navbar
    $('.fixed-top').css('top', $('.top-bar').height());
    $(window).scroll(function () {
        if ($(this).scrollTop()) {
            $('.fixed-top').addClass('bg-dark').css('top', 0);
        } else {
            $('.fixed-top').removeClass('bg-dark').css('top', $('.top-bar').height());
        }
    });
    
    
    // Back to top button
    $(window).scroll(function () {
        if ($(this).scrollTop() > 300) {
            $('.back-to-top').fadeIn('slow');
        } else {
            $('.back-to-top').fadeOut('slow');
        }
    });
    $('.back-to-top').click(function () {
        $('html, body').animate({scrollTop: 0}, 1500, 'easeInOutExpo');
        return false;
    });


    // Header carousel
    $(".header-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1500,
        loop: true,
        nav: true,
        dots: false,
        items: 1,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ]
    });


    // Facts counter
    $('[data-toggle="counter-up"]').counterUp({
        delay: 10,
        time: 2000
    });


    // Testimonials carousel
    $(".testimonial-carousel").owlCarousel({
        autoplay: true,
        smartSpeed: 1000,
        margin: 25,
        loop: true,
        center: true,
        dots: false,
        nav: true,
        navText : [
            '<i class="bi bi-chevron-left"></i>',
            '<i class="bi bi-chevron-right"></i>'
        ],
        responsive: {
            0:{
                items:1
            },
            768:{
                items:2
            },
            992:{
                items:3
            }
        }
    });
    
    // WhatsApp message
    var name ="";
    var message = "";
    $("#person").change(function(){
        name = $("#person").val();
    });
    $("#message").change(function(){
        message = $("#message").val();

    });
   $("#send").click(function(){
        var contact = $("#contact").val();
        var whatsappURL = "https://api.whatsapp.com/send?phone="+contact+"&text="+name+" - "+message;
        $('#send').attr('href', whatsappURL);

   });
        

    

})(jQuery);

