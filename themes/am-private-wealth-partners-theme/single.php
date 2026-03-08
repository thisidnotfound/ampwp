<?php get_header(); ?>
<main>
	<?php if (have_posts()) : ?>
		<article>
			<?php while (have_posts()) : the_post();
				$layouts = get_field('layouts');

			?>
				<?php if ($layouts == 'dark') { ?>
					<div class="hero-layout--dark">
						<?php get_template_part('components/hero-news-insights-dark'); ?>

					</div>

				<?php } else if ($layouts == 'light') { ?>
					<div class="hero-layout--light">

						<?php get_template_part('components/hero-news-insights-light'); ?>
					</div>
				<?php } else { ?>
					<div class="hero-layout--dark">

						<?php get_template_part('components/hero-news-insights-dark'); ?>
					</div>
				<?php }  ?>
				<?php get_template_part('modules/content-modules'); ?>

				<div class="container mt-5 mt-lg-0">
					<div class="container-flex">
						<div class="post-content">

							<?php the_content(); ?>
							<?php if (has_category('thought-leadership')) : ?>
								<div class="mt-5">
									<a href="<?php echo site_url(); ?>/disclosures/" target="_blank">See Thought Leadership Disclosure</a>

								</div>
							<?php endif; ?>
						</div>
						<div class="sidebar">
							<?php get_template_part('components/sidebar-news'); ?>

						</div>
					</div>
					<div class="container-flex post-footer pt-5">
						<?php get_template_part('components/back-to-top'); ?>

					</div>


				</div>

				<?php // tags
				$post_tags = get_the_tags();
				if ($post_tags) { ?>
					<nav>
						<h4>Tags</h4>
						<ul>
							<?php foreach ($post_tags as $tag) {
								echo '<li><a href="' . get_term_link($tag->term_id) . '">' . $tag->name . '</a></li>';
							} ?>
						</ul>
					</nav>
				<?php } ?>
		</article>
	<?php endwhile;
		else : ?>
	<article>
		<p>Sorry, no posts matched your criteria.</p>
	</article>
<?php endif; ?>
</main>
<?php get_footer(); ?>