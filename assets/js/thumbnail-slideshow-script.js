/**
 * Thumbnail Slideshow Widget - Frontend JavaScript
 * 
 * Handles all slideshow interactions, animations, and lightbox integration
 */

(function($) {
    'use strict';

    var ThumbnailSlideshow = function($scope, $) {
        var $wrapper = $scope.find('.thumbnail-slideshow-wrapper');

        if (!$wrapper.length) {
            console.warn('Thumbnail Slideshow: Wrapper not found');
            return;
        }

        var settings = $wrapper.data('settings') || {};
        var $mainContainer = $wrapper.find('.thumbnail-slideshow-main');
        var $slides = $wrapper.find('.thumbnail-slideshow-slide');
        var $thumbnails = $wrapper.find('.thumbnail-slideshow-thumbnail');
        var $bullets = $wrapper.find('.thumbnail-slideshow-bullet');
        var $prevArrow = $wrapper.find('.thumbnail-slideshow-arrow-prev');
        var $nextArrow = $wrapper.find('.thumbnail-slideshow-arrow-next');

        var currentSlide = 0;
        var totalSlides = $slides.length;
        var isAnimating = false;
        var autoplayInterval = null;
        var thumbnailsCount = settings.thumbnailsCount || 4;
        var maxPaginationBullets = settings.maxPaginationBullets || 7;

        /**
         * Initialize the slideshow
         */
        function init() {
            if (totalSlides === 0) {
                return;
            }

            // Set up event handlers
            setupEventHandlers();
            
            // Update responsive thumbnails count
            updateResponsiveThumbnailsCount();
            
            // Update thumbnail visibility
            updateThumbnailsVisibility();
            
            // Update pagination visibility
            updatePaginationVisibility();
            
            // Configure lightbox if enabled
            if (settings.enableLightbox) {
                configureLightbox();
            }
            
            // Start autoplay if enabled
            if (settings.autoplay) {
                startAutoplay();
            }

            // Handle window resize
            $(window).on('resize', debounce(function() {
                updateResponsiveThumbnailsCount();
                updateThumbnailsVisibility();
                updatePaginationVisibility();
            }, 250));
        }

        /**
         * Set up all event handlers
         */
        function setupEventHandlers() {
            // Navigation arrows
            $prevArrow.on('click', function(e) {
                e.preventDefault();
                goToPrevSlide();
            });

            $nextArrow.on('click', function(e) {
                e.preventDefault();
                goToNextSlide();
            });

            // Thumbnails
            $thumbnails.on('click', function() {
                var index = $(this).data('thumbnail-index');
                goToSlide(index);
            });

            // Pagination bullets
            $bullets.on('click', function() {
                var index = $(this).data('bullet-index');
                goToSlide(index);
            });

            // Keyboard navigation
            $wrapper.on('keydown', function(e) {
                if (e.keyCode === 37) { // Left arrow
                    goToPrevSlide();
                } else if (e.keyCode === 39) { // Right arrow
                    goToNextSlide();
                }
            });

            // Pause autoplay on hover
            if (settings.autoplay) {
                $mainContainer.on('mouseenter', function() {
                    pauseAutoplay();
                });

                $mainContainer.on('mouseleave', function() {
                    startAutoplay();
                });
            }

            // Touch/Swipe support
            setupTouchEvents();
        }

        /**
         * Set up touch events for swipe functionality
         */
        function setupTouchEvents() {
            var touchStartX = 0;
            var touchEndX = 0;
            var touchStartY = 0;
            var touchEndY = 0;
            var minSwipeDistance = 50;

            $mainContainer.on('touchstart', function(e) {
                touchStartX = e.originalEvent.touches[0].clientX;
                touchStartY = e.originalEvent.touches[0].clientY;
            });

            $mainContainer.on('touchend', function(e) {
                touchEndX = e.originalEvent.changedTouches[0].clientX;
                touchEndY = e.originalEvent.changedTouches[0].clientY;
                handleSwipe();
            });

            function handleSwipe() {
                var diffX = touchEndX - touchStartX;
                var diffY = touchEndY - touchStartY;
                
                // Check if horizontal swipe is dominant
                if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > minSwipeDistance) {
                    if (diffX > 0) {
                        goToPrevSlide();
                    } else {
                        goToNextSlide();
                    }
                }
            }
        }

        /**
         * Get responsive thumbnails count based on current breakpoint
         */
        function updateResponsiveThumbnailsCount() {
            var windowWidth = $(window).width();
            
            // Get responsive settings from data attributes
            var desktopCount = $wrapper.data('thumbnails-count-desktop') || settings.thumbnailsCount || 4;
            var tabletCount = $wrapper.data('thumbnails-count-tablet') || desktopCount;
            var mobileCount = $wrapper.data('thumbnails-count-mobile') || tabletCount;

            if (windowWidth < 768) {
                thumbnailsCount = mobileCount;
            } else if (windowWidth < 1024) {
                thumbnailsCount = tabletCount;
            } else {
                thumbnailsCount = desktopCount;
            }
        }

        /**
         * Update which thumbnails are visible based on current slide
         */
        function updateThumbnailsVisibility() {
            if (totalSlides <= thumbnailsCount) {
                // Show all thumbnails
                $thumbnails.removeClass('hidden').css('display', '');
                return;
            }

            // Calculate which thumbnails to show
            var startIndex = Math.max(0, currentSlide - Math.floor(thumbnailsCount / 2));
            var endIndex = Math.min(totalSlides, startIndex + thumbnailsCount);

            // Adjust if we're at the end
            if (endIndex === totalSlides) {
                startIndex = Math.max(0, totalSlides - thumbnailsCount);
            }

            // Hide all thumbnails first
            $thumbnails.addClass('hidden').css('display', 'none');

            // Show visible thumbnails
            for (var i = startIndex; i < endIndex; i++) {
                $thumbnails.eq(i).removeClass('hidden').css('display', '');
            }
        }

        /**
         * Update which pagination bullets are visible
         */
        function updatePaginationVisibility() {
            if (totalSlides <= maxPaginationBullets) {
                // Show all bullets
                $bullets.removeClass('hidden').css('display', '');
                return;
            }

            // Calculate which bullets to show
            var startIndex = Math.max(0, currentSlide - Math.floor(maxPaginationBullets / 2));
            var endIndex = Math.min(totalSlides, startIndex + maxPaginationBullets);

            // Adjust if we're at the end
            if (endIndex === totalSlides) {
                startIndex = Math.max(0, totalSlides - maxPaginationBullets);
            }

            // Hide all bullets first
            $bullets.addClass('hidden').css('display', 'none');

            // Show visible bullets
            for (var i = startIndex; i < endIndex; i++) {
                $bullets.eq(i).removeClass('hidden').css('display', '');
            }
        }

        /**
         * Go to a specific slide
         */
        function goToSlide(index, skipAnimation) {
            if (isAnimating || index === currentSlide || index < 0 || index >= totalSlides) {
                return;
            }

            isAnimating = true;

            var $currentSlide = $slides.eq(currentSlide);
            var $nextSlide = $slides.eq(index);
            var direction = index > currentSlide ? 'next' : 'prev';
            var animationSpeed = skipAnimation ? 0 : (settings.transitionSpeed || 500);

            // Remove active classes
            $slides.removeClass('active prev next');
            $thumbnails.removeClass('active');
            $bullets.removeClass('active').attr('aria-selected', 'false');

            // Set up animation classes
            $currentSlide.addClass(direction === 'next' ? 'prev' : 'next');
            $nextSlide.addClass(direction);

            // Trigger animation
            setTimeout(function() {
                $nextSlide.addClass('active');
                
                setTimeout(function() {
                    $currentSlide.removeClass('prev next');
                    $nextSlide.removeClass('prev next');
                    
                    // Update active states
                    $thumbnails.eq(index).addClass('active');
                    $bullets.eq(index).addClass('active').attr('aria-selected', 'true');
                    
                    currentSlide = index;
                    isAnimating = false;

                    // Update thumbnail visibility
                    updateThumbnailsVisibility();
                    
                    // Update pagination visibility
                    updatePaginationVisibility();
                }, animationSpeed);
            }, 10);
        }

        /**
         * Go to next slide
         */
        function goToNextSlide() {
            var nextIndex;
            
            if (settings.infiniteLoop) {
                nextIndex = (currentSlide + 1) % totalSlides;
            } else {
                nextIndex = Math.min(currentSlide + 1, totalSlides - 1);
            }
            
            goToSlide(nextIndex);
        }

        /**
         * Go to previous slide
         */
        function goToPrevSlide() {
            var prevIndex;
            
            if (settings.infiniteLoop) {
                prevIndex = (currentSlide - 1 + totalSlides) % totalSlides;
            } else {
                prevIndex = Math.max(currentSlide - 1, 0);
            }
            
            goToSlide(prevIndex);
        }

        /**
         * Start autoplay
         */
        function startAutoplay() {
            if (!settings.autoplay || autoplayInterval) {
                return;
            }

            autoplayInterval = setInterval(function() {
                goToNextSlide();
            }, settings.autoplaySpeed || 5000);
        }

        /**
         * Pause autoplay
         */
        function pauseAutoplay() {
            if (autoplayInterval) {
                clearInterval(autoplayInterval);
                autoplayInterval = null;
            }
        }

        /**
         * Configure lightbox
         */
        function configureLightbox() {
            // Hide lightbox buttons based on settings
            var lightboxOptions = settings.lightboxOptions || {};
            var lightboxId = $wrapper.data('lightbox-id');

            // Wait for lightbox to open and apply customizations
            $(document).on('click', 'a[data-elementor-lightbox-slideshow="' + lightboxId + '"]', function() {
                // Wait for lightbox to be created
                setTimeout(function() {
                    var $lightbox = $('.elementor-lightbox:visible, .elementor-slideshow:visible');

                    if ($lightbox.length) {
                        var $header = $lightbox.find('.elementor-slideshow__header');

                        // Hide share button (svg with eicon-share-arrow)
                        if (!lightboxOptions.share) {
                            $header.find('svg.e-eicon-share-arrow, use[xlink\\:href="#eicon-share-arrow"]').closest('svg').hide();
                            $header.find('.elementor-slideshow__share-menu').hide();
                        }

                        // Hide zoom buttons (zoom in and zoom out)
                        if (!lightboxOptions.zoom) {
                            $header.find('svg.e-eicon-zoom-in-bold, use[xlink\\:href="#eicon-zoom-in-bold"]').closest('svg').hide();
                            $header.find('svg.e-eicon-zoom-out-bold, use[xlink\\:href="#eicon-zoom-out-bold"]').closest('svg').hide();
                        }

                        // Hide fullscreen buttons (expand and minimize)
                        if (!lightboxOptions.fullscreen) {
                            $header.find('svg.e-eicon-frame-expand, use[xlink\\:href="#eicon-frame-expand"]').closest('svg').hide();
                            $header.find('svg.e-eicon-frame-minimize, use[xlink\\:href="#eicon-frame-minimize"]').closest('svg').hide();
                        }

                        // Hide slideshow button (play button if it exists)
                        if (!lightboxOptions.slideshow) {
                            $header.find('svg.e-eicon-play, use[xlink\\:href="#eicon-play"]').closest('svg').hide();
                        }

                        // Note: Download button is typically not in the header, check footer or other locations
                        if (!lightboxOptions.download) {
                            $lightbox.find('a[download], .elementor-lightbox__item__download').hide();
                        }
                    }
                }, 150);
            });
        }

        /**
         * Debounce function
         */
        function debounce(func, wait) {
            var timeout;
            return function() {
                var context = this;
                var args = arguments;
                clearTimeout(timeout);
                timeout = setTimeout(function() {
                    func.apply(context, args);
                }, wait);
            };
        }

        // Initialize the slideshow
        init();
    };

    // Initialize on Elementor frontend
    $(window).on('elementor/frontend/init', function() {
        elementorFrontend.hooks.addAction('frontend/element_ready/thumbnail-slideshow.default', ThumbnailSlideshow);
    });

})(jQuery);
