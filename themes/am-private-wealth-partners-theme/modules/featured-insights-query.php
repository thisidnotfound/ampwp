<?php
// Arguments for the query
$args = array(
    'post_type' => 'news-insights',
    'posts_per_page' => 1,
    'orderby' => 'date',
    'order' => 'DESC',
    'tax_query' => array(
        array(
            'taxonomy' => 'category',
            'field'    => 'slug',
            'terms'    => 'featured-insight',
        ),
    ),
);

// The Query
$query = new WP_Query($args);
?>

<?php if ($query->have_posts()): ?>
    <section id="featuredInsights" class="featured-insights">
        <?php while ($query->have_posts()): $query->the_post();
            $link = get_the_permalink();
            $header = get_the_title();
            $background_image_ID = get_post_thumbnail_id();
            $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
            $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true); ?>
            <div class="featured-insight vert-padding bg-very-light-blue">
                <div class="container">
                    <div class="container-flex align-items-center">
                        <div class="col-12 col-lg-6 pe-lg-5">
                            <h2 class="dark-blue-text eyebrow bright-blue-text text-light-blue text-uppercase font-bold letter-spacing-150 pe-lg-5 mb-5 d-lg-none text-light-blue" style="color: #45a6dc!important;">Latest News</h2>
                            <div class="img-wrap mb-4 mb-lg-0">
                                <img class="w-100 h-100 object-cover object-center featured-insight__image" src="<?php echo esc_url($background_image_URL); ?>" alt="<?php echo esc_attr($background_image_ALT); ?>">
                            </div>
                        </div>
                        <div class="col-12 col-lg-5 mx-lg-auto">
                            <h2 class="dark-blue-text eyebrow bright-blue-text text-light-blue text-uppercase font-bold letter-spacing-150 pe-lg-5 mb-5 d-none d-lg-block text-light-blue" style="color: #45a6dc!important;">Latest News</h2>
                            <?php if ($header) { ?>
                                <?php $terms = get_the_terms(get_the_ID(), 'publication'); ?>
                                <?php if ('' != $terms) { ?>
                                    <h4><?php echo $terms[0]->name; ?></h4>
                                <?php } ?>
                                <h3 class="dark-blue-text font-size-34 line-height-32 font-size-lg-42 line-height-lg-42 pe-lg-5 mt-0 mb-5 link-dark-blue link-hover-light-blue">
                                    <a href="<?php echo esc_url($link); ?>">
                                        <?php echo wp_kses_post($header); ?>
                                    </a>
                                </h3>
                            <?php } ?>
                            <div class="mb-5">
                                <?php get_template_part('components/post-meta-news-insights') ?>

                            </div>
                            <div class="link hover-animate-up link-dark-blue">
                                <a href="<?php echo esc_url($link); ?>"><span class="label">Read More</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    </section>
    <?php wp_reset_postdata(); ?>
<?php else: ?>
<?php endif; ?>