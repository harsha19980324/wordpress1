(function($) {
    'use strict';

  /*
  |--------------------------------------------------------------------------
  | Template Name: Solutek
  | Author: ThemeServices
  | Version: 1.0.0
  |--------------------------------------------------------------------------
  |--------------------------------------------------------------------------
  | TABLE OF CONTENTS:
  |--------------------------------------------------------------------------
  |
  | 1. Header Search
  | 2. Mobile Menu
  | 3. Sticky
  | 4. testimonial One Active
  | 5. project One Active
  | 6. project two Active
  | 7. Brand Active
  | 8. testimonial two Active
  | 9. testimonial three Active
  | 10. WOW active js 
  | 11. curseer animation
  | 12. Cart Plus Minus Button
  | 13. Venubox
  | 14. project area box
  | 15. accordion
  | 16. isotopInit
  | 17. Data Background
  | 18. counterInit
  |
  */

    $(function () {
        counterInit();
        isotopInit();
        $('body').addClass('loaded');
    });

	// 1. Header Search
	if($('.search-box-outer').length) {
		$('.search-box-outer').on('click', function() {
			$('body').addClass('search-active');
		});
		$('.close-search').on('click', function() {
			$('body').removeClass('search-active');
		});
	}
	
	// 2. Mobile Menu
    $('.mobile-menu nav').meanmenu({
        meanScreenWidth: "991",
        meanMenuContainer: ".mobile-menu",
        meanMenuOpen: "<span></span> <span></span> <span></span>",
        onePage: false,
    });	

    // 3. sticky
    var wind = $(window);
    var sticky = $('#sticky-header');
    wind.on('scroll', function () {
        var scroll = wind.scrollTop();
        if (scroll < 100) {
            sticky.removeClass('sticky');
        } else {
            sticky.addClass('sticky');
        }
    });

    // 4. testimonial One Active
    $('.hero-active').owlCarousel({
        loop: true,
        autoplay: true,
		smartSpeed: 2500,
        autoplayTimeout: 6500,
        dots:false,
        nav:true,
        margin: 30,
        navText: ["next", "prev"],
        responsive: {
			320: {
                items: 1
            },
			480: {
                items:1
            },
            600: {
                items: 1
            },
            768: {
                items: 1
            },
            992: {
                items: 1
            },
            1000: {
                items: 1
            },
            1920: {
                items: 1
            }
        }
    })  

    // 5. project One Active
    $('.project_list').owlCarousel({
        loop: true,
        autoplay: true,
		smartSpeed: 1500,
        autoplayTimeout: 2800,
        dots: true,
        nav: false,
        margin: 30,
        navText: ["<i class='bi bi-arrow-right''></i>", "<i class='bi bi-arrow-left''></i>"],
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 2
            },
            1000: {
                items: 3
            },
            1920: {
                items: 5
            }
        }
    }) 

    // 6. project two Active
    $('.project_item').owlCarousel({
        loop: true,
        autoplay: true,
        smartSpeed: 1500,
        autoplayTimeout: 2800,
        dots:false,
        nav:true,
        margin: 30,
        navText: ["<i class='bi bi-arrow-left''></i>", "<i class='bi bi-arrow-right''></i>"],
        responsive: {
            0: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 3
            },
            1000: {
                items: 3
            },
            1920: {
                items: 4
            }
        }
    }) 

    // 7. Brand Active
    $('.brand_list').owlCarousel({
        loop: true,
        autoplay: true,
		smartSpeed: 1500,
        autoplayTimeout: 2800,
        dots: false,
        nav: false,
        navText: ["<i class='bi bi-chevron-left''></i>", "<i class='bi bi-chevron-right''></i>"],
        responsive: {
			320: {
                items: 1
            },
			480: {
                items: 2
            },
            600: {
                items: 2
            },
            768: {
                items: 3
            },
            992: {
                items: 3
            },
            1000: {
                items: 4
            },
            1920: {
                items: 5
            }
        }
    })  

    // 8. testimonial two Active
    $('.testi_list').owlCarousel({
        loop: true,
        autoplay: true,
		smartSpeed: 1500,
        autoplayTimeout: 2800,
        dots: false,
        nav: false,
        margin: 30,
        navText: ["<i class='bi bi-chevron-left''></i>", "<i class='bi bi-chevron-right''></i>"],
        responsive: {
			320: {
                items: 1
            },
			480: {
                items:1
            },
            600: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 2
            },
            1000: {
                items: 3
            },
            1920: {
                items: 3
            }
        }
    })  

    // 9. testimonial three Active
    $('.testi_inner').owlCarousel({
        loop: true,
        autoplay: true,
		smartSpeed: 1500,
        autoplayTimeout: 2800,
        dots:true,
        nav:false,
        margin: 30,
        navText: ["<i class='bi bi-chevron-left''></i>", "<i class='bi bi-chevron-right''></i>"],
        responsive: {
			320: {
                items: 1
            },
			480: {
                items:1
            },
            600: {
                items: 1
            },
            768: {
                items: 2
            },
            992: {
                items: 2
            },
            1000: {
                items: 2
            },
            1920: {
                items: 2
            }
        }
    })  
  
    // 10. WOW active js 
    new WOW().init();

    // 11. curseer animation
    var curser = document.querySelector(".curser");
    var curser2 = document.querySelector(".curser2");
    document.addEventListener("mousemove", function(e){
        curser.style.cssText = curser2.style.cssText = "left: " + e.clientX + "px; top: " + e.clientY + "px;";
    });

    // 12. Cart Plus Minus Button
    $('.ctnbutton').on('click', function () {
        var $button = $(this);
        var oldValue = $button.parent().find('input').val();
        if ($button.hasClass('inc')) {
            var newVal = parseFloat(oldValue) + 1;
        } else {
            // Don't allow decrementing below zero
            if (oldValue > 1) {
                var newVal = parseFloat(oldValue) - 1;
            } else {
                newVal = 1;
            }
        }
        $button.parent().find('input').val(newVal);
    });

	// 13. Venubox
    $('.venobox').venobox({
        numeratio: true,
        infinigall: true
    });

    // 14. project area box
    $.scrollUp({
        scrollText: '<i class="fa fa-angle-up"></i>',
        easingType: 'linear',
        scrollSpeed: 900,
        animation: 'fade'
    })

    // 15. accordion
    $('.cs_accordian').children('.cs_accordian_body').hide();
    $('.cs_accordian.active').children('.cs_accordian_body').show();
    $('.cs_accordian_head').on('click', function () {
      $(this)
        .parent('.cs_accordian')
        .siblings()
        .children('.cs_accordian_body')
        .slideUp(250);
      $(this).siblings().slideDown(250);
      $(this)
        .parent()
        .parent()
        .siblings()
        .find('.cs_accordian_body')
        .slideUp(250);
      /* Accordian Active Class */
      $(this).parents('.cs_accordian').addClass('active');
      $(this).parent('.cs_accordian').siblings().removeClass('active');
    });

    $(window).on('scroll', function () {
        var scrolled = $(window).scrollTop();
        if (scrolled > 300) $('.go-top').addClass('active');
        if (scrolled < 300) $('.go-top').removeClass('active');
    });

    $('.go-top').on('click', function () {
        $("html, body").animate({
            scrollTop: "0"
        }, 1200);
    });

    // 16. isotopInit
    function isotopInit() {
          $('.image_load').imagesLoaded(function () {
            if ($.fn.isotope) {
                var $portfolio = $('.image_load');
                $portfolio.isotope({
                    itemSelector: '.grid-item',
                    filter: '*',
                    resizesContainer: true,
                    layoutMode: 'masonry',
                    transitionDuration: '0.8s'
                });
                $('.menu-filtering li').on('click', function () {
                    $('.menu-filtering li').removeClass('current_menu_item');
                    $(this).addClass('current_menu_item');
                    var selector = $(this).attr('data-filter');
                    $portfolio.isotope({
                        filter: selector,
                    });
                });
            }
        });
    }

    // 17. Data Background
    $('[data-src]').each(function () {
      var src = $(this).attr('data-src');
      $(this).css({
        'background-image': 'url(' + src + ')',
      });
    });

    $("[data-bg-color]").each(function () {
        $(this).css("background-color", $(this).attr("data-bg-color"));
    });

    // 18. counterInit
    function counterInit() {
      $(window).on('scroll', function () {
        function winScrollPosition() {
          var scrollPos = $(window).scrollTop(),
            winHeight = $(window).height();
          var scrollPosition = Math.round(scrollPos + winHeight / 1.2);
          return scrollPosition;
        }
        $('.odometer').each(function () {
          var elemOffset = $(this).offset().top;
          if (elemOffset < winScrollPosition()) {
            $(this).html($(this).data('count-to'));
          }
        });
      });
    }

     // Sidebar
    jQuery(document).ready(function (o) {
            0 < o(".offset-side-bar").length &&
                o(".offset-side-bar").on("click", function (e) {
                    e.preventDefault(), e.stopPropagation(), o(".cart-group").addClass("isActive");
                }),
                0 < o(".close-side-widget").length &&
                    o(".close-side-widget").on("click", function (e) {
                        e.preventDefault(), o(".cart-group").removeClass("isActive");
                    }),
                0 < o(".navSidebar-button").length &&
                    o(".navSidebar-button").on("click", function (e) {
                        e.preventDefault(), e.stopPropagation(), o(".info-group").addClass("isActive");
                    }),
                0 < o(".close-side-widget").length &&
                    o(".close-side-widget").on("click", function (e) {
                        e.preventDefault(), o(".info-group").removeClass("isActive");
                    }),
                o("body").on("click", function (e) {
                    o(".info-group").removeClass("isActive"), o(".cart-group").removeClass("isActive");
                }),
                o(".xs-sidebar-widget").on("click", function (e) {
                    e.stopPropagation();
                }),
                0 < o(".xs-modal-popup").length &&
                    o(".xs-modal-popup").magnificPopup({
                        type: "inline",
                        fixedContentPos: !2,
                        fixedBgPos: !0,
                        overflowY: "auto",
                        closeBtnInside: !2,
                        callbacks: {
                            beforeOpen: function () {
                                this.st.mainClass = "my-mfp-slide-bottom xs-promo-popup";
                            },
                        },
                    });
            });

        // Sidebar
        jQuery(document).ready(function () {
            $('.nav-btn a i').on('click', function () {
                $('.xs-sidebar-group').addClass('isActive');
            });

            $('.xs-overlay').on('click', function () {
                $('.xs-sidebar-group').removeClass('isActive');
            });
            
            $('.close-side-widget').on('click', function () {
                $('.xs-sidebar-group').removeClass('isActive');
        });
    });   


})(jQuery);

