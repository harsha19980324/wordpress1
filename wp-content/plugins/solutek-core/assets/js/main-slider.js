;(function($){
    $(window).on('elementor/frontend/init',function(){
      

      var triggerSwiper = [

      ];
      
      $.each(triggerSwiper, function(index, item) {
        elementorFrontend.hooks.addAction('frontend/element_ready/' + item + '.default', function($scope, $) {
          swiperInit();
        });
      });


        elementorFrontend.hooks.addAction( 'frontend/element_ready/hero-banner.default', function(scope,$){  

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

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
        
        });


        elementorFrontend.hooks.addAction( 'frontend/element_ready/solutek-portfolio.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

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
        }); 
          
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
          

        });  

        elementorFrontend.hooks.addAction( 'frontend/element_ready/brand.default', function(scope,$){
          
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

        });


        elementorFrontend.hooks.addAction( 'frontend/element_ready/tp-faq.default', function(scope,$){
          
         $('[data-src]').each(function () {
            var src = $(this).attr('data-src');
            $(this).css({
                'background-image': 'url(' + src + ')',
            });
        });         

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

        });


        elementorFrontend.hooks.addAction( 'frontend/element_ready/testimonial.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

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
        });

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

      
        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/contact-info.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/about.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/tp-award.default', function(scope,$){
          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });
        }); 

        elementorFrontend.hooks.addAction( 'frontend/element_ready/services.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });          

        }); 

        elementorFrontend.hooks.addAction( 'frontend/element_ready/tp-fact.default', function(scope,$){
                
          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });  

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
          
        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/page-banner.default', function(scope,$){
            
          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

        });   

        elementorFrontend.hooks.addAction( 'frontend/element_ready/portfolio-tab.default', function(scope,$){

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

        });


        elementorFrontend.hooks.addAction( 'frontend/element_ready/case-study.default', function(scope,$){
          
          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });
          

        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/features.default', function(scope,$){
          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });
        });

        elementorFrontend.hooks.addAction( 'frontend/element_ready/service-details.default', function(scope,$){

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

        });



      
        elementorFrontend.hooks.addAction( 'frontend/element_ready/blogpost.default', function(scope,$){

          $('[data-src]').each(function () {
              var src = $(this).attr('data-src');
              $(this).css({
                  'background-image': 'url(' + src + ')',
              });
          });

        });



    });
})(jQuery);