$(document).ready(function(){$(window).scroll(function(){$(document).scrollTop()>0?$("header").addClass("headerfixed"):$("header").removeClass("headerfixed")})}),$(window).scroll(function(){$(this).scrollTop()>=50?$("#stop").fadeIn(200):$("#stop").fadeOut(200)}),$("#stop").click(function(){$("body,html").animate({scrollTop:0},500)}),$(window).scroll(function(){$(window).scrollTop()>=300?$(".scrollTop").addClass("fixed"):$(".scrollTop").removeClass("fixed")}),$(".owl-recent").owlCarousel({loop:!0,nav:!0,dots:!0,autoplay:!0,smartSpeed:5e3,responsive:{0:{items:1,margin:10},640:{items:1},768:{items:1},992:{items:2,margin:10},1099:{items:2,margin:40.5},1200:{items:2,margin:83.5}}}),$(".owl-pride").owlCarousel({loop:!0,nav:!0,autoplay:!0,smartSpeed:5e3,responsive:{0:{items:1,margin:10},640:{items:1},768:{items:1},992:{items:2,margin:10},1099:{items:2,margin:40.5},1200:{items:2,margin:83.5}}}),$(document).click(function(e){$(".navbar-collapse").collapse("hide")}),$(".navbar-collapse").click(function(e){e.stopPropagation()}),$(document).ready(function(){$(".user_llk").click(function(){$(".rr001").slideToggle()})}),$(document).on("click",function(){var e=$(event.target);!e.closest(".rr001").length&&!e.closest(".user_llk").length&&$(".rr001").is(":visible")&&$(".rr001").slideUp(),!e.closest(".rr002").length&&!e.closest(".cclk").length&&$(".rr002").is(":visible")&&$(".rr002").slideUp()}),$(".owl-testi").owlCarousel({loop:!0,margin:10,nav:!0,dots:!0,items:1}),$(".owl-prider").owlCarousel({loop:!0,nav:!0,responsive:{0:{items:1},576:{items:2,margin:10},1099:{items:2,margin:62}}});let lastScrollTop=0;window.addEventListener("scroll",()=>{let e=window.pageYOffset||document.documentElement.scrollTop;lastScrollTop=e}),$(function(){$("#swappable-title").sloganRoulette({autoplay:!0,repeat:!0,startDelay:700,interval:1e3,outClass:"welcfadeout",inClass:"welcfadein",slogans:["enjoyable","productive","interactive"]})});



$('.associated_logo').owlCarousel({
    loop:true,
    margin:10,
    nav:false,
    dots:false,
    autoplay:true,
    autoPlayTimeout:300,
        autoplaySpeed:3000,
    responsiveClass:true,
    responsive:{
        0:{
            items:1,
        },
        600:{
            items:1,
        },
        1000:{
            items:1,
        }
    }
})
