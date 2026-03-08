jQuery(document).ready(function ($) {
	$("#header-1 .hamburger-menu").click(function () {
		$(this).toggleClass("open");
		$('#header-1').toggleClass("open");
		$("#header-1 .header-nav").toggle();
		$("body").toggleClass("nav-locked");
	});

	$("#header-2 .hamburger-menu").click(function () {
		$(this).toggleClass("open");
		$('#header-2').toggleClass("open");
		$("#header-2 .header-nav").toggle();
		$("body").toggleClass("nav-locked");
	});

	$(".menu-item-has-children > a").click(function (e) {
		e.preventDefault();
		var $this = $(this);
		var $subMenu = $this.siblings(".sub-menu");

		if ($this.hasClass("menu-active")) {
			$subMenu.removeClass('open');
			$this.removeClass('menu-active');
		} else {
			$(".menu-item-has-children .sub-menu").removeClass('open');
			$(".menu-item-has-children > a").removeClass('menu-active');

			$subMenu.addClass("open");
			$this.addClass('menu-active');
		}
	});


	$("#aNewWealthManagementModel, #contact").on("click", ".has-modal > .thumbnail", function () {
		$(this).closest(".has-modal").find(".bio-modal").fadeIn();
		$("body").addClass("scroll-locked");
	});

	$("#aNewWealthManagementModel, #contact").on("click", ".has-modal #close-modal", function (e) {
		e.preventDefault();
		$(this).closest(".bio-modal").fadeOut();
		$("body").removeClass("scroll-locked");
	});



	if ($("body").hasClass("home")) {
		var splide = new Splide(".hero-carousel .splide", {
			type: "fade", // Ensure the transition type is set to fade
			speed: 2000, // Slow down the transition speed (in milliseconds)
			autoplay: true, // Enable autoplay
			interval: 7500, // Set autoplay interval (in milliseconds)
			pauseOnHover: false, // Do not pause on hover
			arrows: false,
			rewind: true, // Enable looping with fade transition
			classes: {
				fade: 'splide__fade', // Custom class for fade transition
			}
		});

		splide.mount().on("move", function () {
			$(document).trigger("slideChanged");
		});

		// Stop autoplay when play-link is clicked
		$('.play-link').on('click', function (e) {
			e.preventDefault();

			// Stop the autoplay
			splide.options = { ...splide.options, autoplay: false };
			splide.Components.Autoplay.pause();

			var $slideContent = $(this).closest('.slide-content');
			var $vimeoContainer = $slideContent.find('.vimeo-container');
			var vimeoUrl = $(this).data('vimeo-url');

			// Convert the Vimeo URL to the embed URL format
			var videoId = vimeoUrl.split('/').pop();
			var embedUrl = 'https://player.vimeo.com/video/' + videoId;

			if (embedUrl) {
				$('.splide__slide .content').addClass('fade-text');
				$vimeoContainer.find('iframe').attr('src', embedUrl + '?autoplay=1');
			}
		});



		// Resume autoplay when the slider is manually changed after clicking play-link
		splide.on('moved', function () {
			if (!splide.options.autoplay) {
				splide.options = { autoplay: true };
			}
		});
	}

	$(".bio-cards .title a").click(function(e) {
		e.preventDefault();
	});
	

	$("body").removeClass("loading-js").addClass("hero-animate");
	// Add hero-animate--2 class after a delay
	setTimeout(function () {
		$("body").addClass("hero-animate--2");
	}, 500); // Adjust the delay time as needed

	/* Trust, Estate & Foundation: expand service details */
	function tefHeaderOffset() {
		var offset = 0;
		var $h2 = $('#header-2');
		if ($h2.length && $h2.css('position') === 'fixed') {
			var el2 = $h2.get(0);
			if (el2 && el2.getBoundingClientRect) {
				var r2 = el2.getBoundingClientRect();
				if (r2.bottom > 0) {
					offset = Math.max(offset, r2.bottom);
				}
			} else {
				offset = Math.max(offset, $h2.outerHeight() || 0);
			}
		}
		var $h1 = $('#header-1');
		if ($h1.length && $h1.css('position') === 'fixed') {
			var el1 = $h1.get(0);
			if (el1 && el1.getBoundingClientRect) {
				var r1 = el1.getBoundingClientRect();
				if (r1.bottom > 0) {
					offset = Math.max(offset, r1.bottom);
				}
			} else {
				offset = Math.max(offset, $h1.outerHeight() || 0);
			}
		}
		return offset;
	}

	function tefScrollToPanel($panel) {
		if (!$panel || !$panel.length) return;
		var offset = tefHeaderOffset() + 24;
		var top = ($panel.offset() ? $panel.offset().top : 0) - offset;
		if (top < 0) top = 0;
		$('html, body').stop(true).animate({ scrollTop: top }, 450);
	}

	function tefClosePanel($panel) {
		if (!$panel || !$panel.length) return;
		$panel.removeClass('is-open').addClass('tef-panel--collapsed').attr('aria-hidden', 'true');
		$panel.css('max-height', 0);
	}

	function tefOpenPanel(panelId, updateHash) {
		var $panel = $('.tef-panel[data-tef-panel="' + panelId + '"]');
		if (!$panel.length) return;

		// Close others
		$('.tef-panel.is-open').each(function () {
			tefClosePanel($(this));
		});

		$panel.addClass('is-open').removeClass('tef-panel--collapsed').attr('aria-hidden', 'false');
		// Set height for smooth expand
		var el = $panel.get(0);
		$panel.css('max-height', el.scrollHeight + 'px');
		// After the transition, allow natural height so images/fonts can't get cut off.
		setTimeout(function () {
			if ($panel.hasClass('is-open')) {
				$panel.css('max-height', 'none');
			}
		}, 750);

		// Update card ARIA
		$('.tef-service-card').attr('aria-expanded', 'false');
		$('.tef-service-card[data-tef-target="' + panelId + '"]').attr('aria-expanded', 'true');

		if (updateHash) {
			try {
				history.replaceState(null, '', '#' + panelId);
			} catch (e) {}
		}
	}

	$(document).on('click', '.tef-service-card', function (e) {
		var panelId = $(this).data('tefTarget');
		if (!panelId) return;

		e.preventDefault();

		var $panel = $('.tef-panel[data-tef-panel="' + panelId + '"]');
		if (!$panel.length) return;

		if ($panel.hasClass('is-open')) {
			tefClosePanel($panel);
			$(this).attr('aria-expanded', 'false');
			return;
		}

		tefOpenPanel(panelId, true);
		// Scroll after layout updates so the panel top isn't cut off.
		setTimeout(function () {
			tefScrollToPanel($panel);
		}, 30);
		// Correct again after the expand transition settles.
		setTimeout(function () {
			tefScrollToPanel($panel);
		}, 820);
	});

	// Open a panel when arriving via hash
	if (window.location.hash) {
		var hashId = window.location.hash.replace('#', '');
		if (hashId) {
			setTimeout(function () {
				tefOpenPanel(hashId, false);
				var $panel = $('.tef-panel[data-tef-panel="' + hashId + '"]');
				setTimeout(function () { tefScrollToPanel($panel); }, 30);
				setTimeout(function () { tefScrollToPanel($panel); }, 820);
			}, 50);
		}
	}

	// Keep expanded height correct on resize
	$(window).on('resize', function () {
		var $open = $('.tef-panel.is-open');
		if ($open.length) {
			$open.each(function () {
				this.style.maxHeight = this.scrollHeight + 'px';
			});
		}
	});

});

jQuery(document).ready(function ($) {
	// Listen for custom slide change event
	$(document).on('slideChanged', function () {
		var $slideContentWrapper = $(this).closest('.splide__slide .content');

		$('.vimeo-container iframe').each(function () {
			var $iframe = $(this);
			$iframe.attr('src', ''); // Clear the iframe source to stop the video
			$('.splide__slide .content').removeClass('fade-text');
		});
	});
});



document.addEventListener('DOMContentLoaded', function () {
	const searchInput = document.getElementById('search-input');
	const bioCards = document.querySelectorAll('#bio-cards .card');

	searchInput.addEventListener('input', function () {
		const searchTerm = searchInput.value.toLowerCase();

		bioCards.forEach(function (card) {
			const name = card.getAttribute('data-name').toLowerCase();
			if (name.includes(searchTerm)) {
				card.classList.remove('hide'); // Show matching bios
			} else {
				card.classList.add('hide'); // Hide non-matching bios
			}
		});
	});
});




jQuery(document).ready(function ($) {
	$('.gfield_required.gfield_required_text').text('*');
});
