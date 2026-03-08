<?php get_header(); ?>

<main>
	<?php if (is_front_page()) {
		get_template_part('modules/hero-carousel');
	} elseif (is_home()) {
		// do nothing
	} else {
		get_template_part('modules/hero');
	} ?>
	<?php get_template_part('modules/content-modules'); ?>

	<?php if (is_front_page()) { ?>

		<section class="content-module contact-form">
			<div>
				<h2>Contact Us</h2>
				<?php gravity_form('1', false, false, false, false, true, 0, true); ?>
			</div>
		</section>
	<?php } ?>
</main>
<?php get_footer(); ?>