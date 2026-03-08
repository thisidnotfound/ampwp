<!doctype html>
<html <?php language_attributes(); ?>>

<head>

	<!-- Cookie-Script Consent Notice start for ampwp.com -->

	<script type="text/javascript" charset="UTF-8" src="//cdn.cookie-script.com/s/2a318db382a1bdb5b150f34850ff5a73.js"></script>
	<!-- Cookie-Script Consent Notice end for ampwp.com -->


	<!-- OneTrust Cookies Consent Notice start for ampwp.com -->

	<!-- <script src="https://cdn.cookielaw.org/scripttemplates/otSDKStub.js" type="text/javascript" charset="UTF-8" data-domain-script="0192d03a-6605-74dc-bfbe-d99ab3cb1064"></script>
	<script type="text/javascript">
		function OptanonWrapper() {}
	</script> -->
	<!-- OneTrust Cookies Consent Notice end for ampwp.com -->


	<?php
	$uri = $_SERVER['REQUEST_URI'];

	$protocol = ((!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] != 'off') || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";

	$url = $protocol . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];

	if (strpos($url, 'ampwp.com') !== false) { ?>
		<!-- Google tag (gtag.js) -->
		<script async src="https://www.googletagmanager.com/gtag/js?id=G-RDRZ4SXZ4L"></script>
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag(){dataLayer.push(arguments);}
			gtag('js', new Date());

			gtag('config', 'G-RDRZ4SXZ4L');
		</script>
	<?php } ?>
	<meta charset="<?php bloginfo('charset'); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<link rel="profile" href="https://gmpg.org/xfn/11" />
	<?php wp_head(); ?>
</head>

<body <?php body_class(get_browser_mobile_classes() . ' loading-js'); ?>>

	<?php jb_body_begin(); ?>

	<a class="skip-link screen-reader-text" href="#content">
		<?php _e('Skip to content', 'twentynineteen'); ?>
	</a>

	<header id="header-1" class="<?php if (has_nav_menu('header')) { ?> nav-active<?php } ?>">
		<div>
			<div class="upper">
				<?php $headerLogo = get_theme_mod('logo_header', '');
				$headerLogoWidth = get_theme_mod('logo_header_width', '');
				$headerName = get_theme_mod('logo_header_name', '');
				$headerLink = site_url();
				if (!empty($headerLogo)) { ?>
					<div class="logo white" style="width:<?php echo $headerLogoWidth . 'px'; ?>; height:auto;">
						<?php if (!empty($headerLink)) echo "<a id='header-url' href='" . $headerLink . "'>"; ?>
						<img
							id="header-logo"
							src="<?php echo wp_get_attachment_image_src($headerLogo, 'full')[0]; ?>"
							itemprop="logo"
							alt="<?php echo $headerName; ?>" />
						<span id="header-name" class="sr-only"><?php echo $headerName; ?></span>
						<?php if (!empty($headerLink)) echo "</a>"; ?>
					</div>
				<?php } ?>

				<?php $headerLogoColor = get_theme_mod('logo_header_color', '');
				$headerLogoWidthColor = get_theme_mod('logo_header_width_color', '');
				$headerNameColor = 'Alvarez & Marsal Private Wealth Partners';
				$headerLinkColor = site_url();

				if (!empty($headerLogoColor)) { ?>
					<div class="logo color" style="width:<?php echo $headerLogoWidthColor . 'px'; ?>; height:auto;">
						<?php if (!empty($headerLinkColor)) echo "<a id='header-url' href='" . $headerLinkColor . "'>"; ?>
						<img
							id="header-logo"
							src="<?php echo wp_get_attachment_image_src($headerLogoColor, 'full')[0]; ?>"
							itemprop="logo"
							alt="<?php echo $headerNameColor; ?>" />
						<span id="header-name" class="sr-only"><?php echo $headerNameColor; ?></span>
						<?php if (!empty($headerLinkColor)) echo "</a>"; ?>
					</div>
				<?php } ?>

				<?php if (has_nav_menu('header')) { ?>
					<div class="hamburger-menu">
						<span class="bun top"></span>
						<span class="patty middle"></span>
						<span class="bun bottom"></span>
					</div>
				<?php } ?>
			</div>

			<?php if (has_nav_menu('header')) { ?>
				<div class="lower">
					<?php wp_nav_menu(array('theme_location' => 'header', 'container' => 'nav', 'container_class' => 'header-nav')); ?>
				</div>
			<?php } ?>
		</div>
	</header>

	<header id="header-2" class="<?php if (has_nav_menu('header')) { ?> nav-active<?php } ?> bg-white">
		<div>
			<div class="upper">

				<?php $headerLogo = get_theme_mod('logo_header', '');
				$headerLogoWidth = get_theme_mod('logo_header_width', '');
				$headerName = get_theme_mod('logo_header_name', '');
				$headerLink = site_url();
				if (!empty($headerLogo)) { ?>
					<div class="logo white" style="width:<?php echo $headerLogoWidth . 'px'; ?>; height:auto;">
						<?php if (!empty($headerLink)) echo "<a id='header-url' href='" . $headerLink . "'>"; ?>
						<img
							id="header-logo"
							src="<?php echo wp_get_attachment_image_src($headerLogo, 'full')[0]; ?>"
							itemprop="logo"
							alt="<?php echo $headerName; ?>" />
						<span id="header-name" class="sr-only"><?php echo $headerName; ?></span>
						<?php if (!empty($headerLink)) echo "</a>"; ?>
					</div>
				<?php } ?>

				<?php $headerLogoColor = get_theme_mod('logo_header_color', '');
				$headerLogoWidthColor = get_theme_mod('logo_header_width_color', '');
				$headerNameColor = 'Alvarez & Marsal Private Wealth Partners';
				$headerLinkColor = site_url();

				if (!empty($headerLogoColor)) { ?>
					<div class="logo color" style="width:<?php echo $headerLogoWidthColor . 'px'; ?>; height:auto;">
						<?php if (!empty($headerLinkColor)) echo "<a id='header-url' href='" . $headerLinkColor . "'>"; ?>
						<img
							id="header-logo"
							src="<?php echo wp_get_attachment_image_src($headerLogoColor, 'full')[0]; ?>"
							itemprop="logo"
							alt="<?php echo $headerNameColor; ?>" />
						<span id="header-name" class="sr-only"><?php echo $headerNameColor; ?></span>
						<?php if (!empty($headerLinkColor)) echo "</a>"; ?>
					</div>
				<?php } ?>

				<?php if (has_nav_menu('header')) { ?>
					<div class="hamburger-menu">
						<span class="bun top"></span>
						<span class="patty middle"></span>
						<span class="bun bottom"></span>
					</div>
				<?php } ?>
			</div>

			<?php if (has_nav_menu('header')) { ?>
				<div class="lower">
					<?php wp_nav_menu(array('theme_location' => 'header', 'container' => 'nav', 'container_class' => 'header-nav header-nav-2')); ?>
				</div>
			<?php } ?>
		</div>
	</header>
	<script>
		let lastScrollTop = 0;

		window.addEventListener("scroll", function() {
			let scrollTop = window.pageYOffset || document.documentElement.scrollTop;
			if (scrollTop < lastScrollTop && (document.body.scrollTop > 540 || document.documentElement.scrollTop > 540)) {
				document.getElementById("header-2").style.top = "0";
			} else {
				document.getElementById("header-2").style.top = "-350px";
			}
			lastScrollTop = scrollTop <= 0 ? 0 : scrollTop; // For Mobile or negative scrolling
		}, false);
	</script>