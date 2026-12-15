(function ($) {
  'use strict';

  $(function () {
    if (!$.fn || typeof $.fn.slick !== 'function') {
      return;
    }

    var configs = {
      'why-us': {
        slidesToShow: 3,
        autoplaySpeed: 3000,
        responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 2 } },
          { breakpoint: 767, settings: { slidesToShow: 1, arrows: false } }
        ]
      },
      'process': {
        slidesToShow: 3,
        autoplaySpeed: 3000,
        responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 2 } },
          { breakpoint: 767, settings: { slidesToShow: 1, arrows: false } }
        ]
      },
      'guarantees': {
        slidesToShow: 2,
        autoplaySpeed: 3000,
        responsive: [
          { breakpoint: 991, settings: { slidesToShow: 1, arrows: false } }
        ]
      },
      'brands': {
        slidesToShow: 5,
        autoplaySpeed: 3000,
        dots: false,
        responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 4 } },
          { breakpoint: 991, settings: { slidesToShow: 3, arrows: false } },
          { breakpoint: 575, settings: { slidesToShow: 2, arrows: false } }
        ]
      },
      'regions': {
        slidesToShow: 4,
        autoplaySpeed: 3000,
        responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 3 } },
          { breakpoint: 767, settings: { slidesToShow: 2, arrows: false } },
          { breakpoint: 480, settings: { slidesToShow: 1, arrows: false } }
        ]
      },
      'reviews': {
        slidesToShow: 3,
        autoplaySpeed: 3000,
        responsive: [
          { breakpoint: 1199, settings: { slidesToShow: 2 } },
          { breakpoint: 767, settings: { slidesToShow: 1, arrows: false } }
        ]
      }
    };

    $('[data-bs-slider]').each(function () {
      var $el = $(this);
      if ($el.hasClass('slick-initialized')) {
        return;
      }
      var type = $el.attr('data-bs-slider');
      var cfg = configs[type] || {};
      $el.slick($.extend({
        infinite: true,
        autoplay: true,
        autoplaySpeed: 3000,
        speed: 550,
        slidesToScroll: 1,
        pauseOnHover: true,
        pauseOnFocus: true,
        swipeToSlide: true,
        dots: true,
        arrows: true,
        prevArrow: '<button type="button" class="bs-slick-arrow bs-slick-prev" aria-label="Önceki"><i class="fa-solid fa-chevron-left"></i></button>',
        nextArrow: '<button type="button" class="bs-slick-arrow bs-slick-next" aria-label="Sonraki"><i class="fa-solid fa-chevron-right"></i></button>'
      }, cfg));
    });
  });
})(jQuery);
