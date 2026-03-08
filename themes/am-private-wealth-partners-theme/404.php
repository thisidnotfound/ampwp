<?php get_header(); ?>
<main>
	<section class="error-hero">
		<figure style="background: url(<?php echo get_stylesheet_directory_uri(); ?>/images/error-hero.jpg) no-repeat center center; background-size: cover;"></figure>
		<div class="content">
			<div>
				<p class="bordered-header">Error 404</p>
				<h1>The page you are looking for does not exist.</h1>
				<p>Maybe You Were Looking For One Of These Pages?</p>

				<div class="suggested-pages">
					<a href="<?php echo site_url(); ?>">
						<h3 style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/images/error/home-404.jpg);"><span>Home</span></h3>
					</a>

					<a href="<?php echo site_url('/who-we-are/our-team/'); ?>">
						<h3 style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/images/error/team-404.jpg);"><span>Your Wealth Team</span></h3>
					</a>

					<a href="<?php echo site_url('/contact-us/'); ?>">
						<h3 style="background-image: url(<?php echo get_stylesheet_directory_uri(); ?>/images/error/contact-404.jpg);"><span>Contact Us</span></h3>
					</a>
				</div>
			</div>
		</div>
	</section>
</main>
<?php get_footer(); ?>