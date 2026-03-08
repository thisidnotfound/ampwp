<?php
// Arguments for the query
$args = array(
    'post_type' => 'news-insights',
    'posts_per_page' => 3,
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
    <section id="featuredInsightsCarousel" class="featured-insights bg-very-light-blue">
        <div class="splide container px-0" id="splide-featured-insights">
            <h2 class="dark-blue-text eyebrow bright-blue-text text-light-blue text-uppercase font-bold letter-spacing-150 pe-lg-5 mb-5 d-none">Featured Insights</h2>

            <div class="splide__track">
                <ul class="splide__list">
                    <?php while ($query->have_posts()): $query->the_post();
                        $link = get_the_permalink();
                        $header = get_the_title();
                        $background_image_ID = get_post_thumbnail_id();
                        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
                        $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true); ?>
                        <li class="splide__slide">
                            <div class="featured-insight vert-padding bg-very-light-blue">
                                <div class="container">
                                    <div class="container-flex align-items-center">
                                        <div class="col-12 col-lg-6 pe-lg-5">
                                            <h2 class="dark-blue-text eyebrow bright-blue-text text-light-blue text-uppercase font-bold letter-spacing-150 pe-lg-5 mb-5">Featured Insights</h2>
                                            <div class="img-wrap mb-4 mb-lg-0">
                                                <img class="w-100 h-100 object-cover object-center featured-insight__image" src="<?php echo esc_url($background_image_URL); ?>" alt="<?php echo esc_attr($background_image_ALT); ?>">
                                            </div>
                                        </div>
                                        <div class="col-12 col-lg-5 mx-lg-auto">
                                            <h2 class="dark-blue-text eyebrow bright-blue-text text-light-blue text-uppercase font-bold letter-spacing-150 pe-lg-5 mb-5 d-none">Featured Insights</h2>
                                            <?php if ($header) { ?>
                                                <h3 class="featured-insight-header dark-blue-text font-size-34 line-height-32 font-size-lg-68 line-height-lg-66 pe-lg-5 mt-0 mb-5 link-dark-blue link-hover-light-blue">
                                                    <a href="<?php echo esc_url($link); ?>">
                                                        <?php echo esc_html($header); ?> </a>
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
                        </li>
                    <?php endwhile; ?>
                </ul>
            </div>
        </div>
    </section>
    <?php wp_reset_postdata(); ?>
<?php else: ?>
    <p>No featured insights found.</p>
<?php endif; ?>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        new Splide('#splide-featured-insights', {
            type: 'fade',
            autoplay: false,
            interval: 5000,
            pauseOnHover: true,
            arrows: false, // Disable arrows
            pagination: true, // Enable pagination dots
            speed: 1500, // Set the fade transition timing to 1000ms (1 second)

        }).mount();
    });

    // jQuery(document).ready(function($) {
    //     function setEqualHeight() {
    //         var maxHeight = 0;
    //         var headers = $('.featured-insight-header');

    //         // Reset heights
    //         headers.css('height', 'auto');

    //         // Calculate the maximum height
    //         headers.each(function() {
    //             var height = $(this).outerHeight();
    //             if (height > maxHeight) {
    //                 maxHeight = height;
    //             }
    //         });

    //         // Set all headers to the maximum height
    //         headers.css('height', maxHeight + 'px');
    //     }

    //     // Run on load and resize
    //     $(window).on('load resize', setEqualHeight);
    // });
</script>