jQuery(document).ready(function($) {
  $('.one-time').slick({
    dots: false,
    arrows: true,
    infinite: true,
    speed: 300,
    slidesToShow: 1,
    autoplay: true,
    speed: 1000,
    prevArrow: '<button class="slick-prev custom-prev"><i class="fa fa-chevron-left"></i></button>',
    nextArrow: '<button class="slick-next custom-next"><i class="fa fa-chevron-right"></i></button>'
  });
});