<?php
// 'hero_clone' field is an ACF Group. 


if (have_rows('hero_clone_hero')): while (have_rows('hero_clone_hero')) : the_row();

    $header_font_size = get_field('header_font_size');

        $label = get_sub_field('label');
        if (get_sub_field('header')) {
            $header = get_sub_field('header');
        } else {
            $header = get_the_title();
        }
        $text = get_sub_field('text');
        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
        $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true); // Retrieve the ALT text ?>

        <section class="hero">
            <figure>
                <img src="<?php echo esc_url($background_image_URL); ?>" alt="<?php echo esc_attr($background_image_ALT); ?>" style="width: 100%; height: 100%; object-fit:cover; object-position: center;">
            </figure>
            <div class="content">
                <div>
                    <div class="hero-header link hover-accent-left mb-auto">
                        <a href="<?php echo esc_url(site_url() . '/news-insights/'); ?>">
                            <span class="label">Back To News & Insights</span>
                        </a>
                    </div>
                    <div class="hero-body">
                    <?php $terms = get_the_terms(get_the_ID(), 'publication'); ?>
                                <?php if ('' != $terms) { ?>
                                    <h4><?php echo $terms[0]->name; ?></h4>
                                <?php } ?>
                        <?php if ($header) { ?><h1 classs="<?php echo $header_font_size; ?>"><?php echo wp_kses_post($header); ?></h1><?php } ?>
                        <?php if ($text) { ?><?php echo wp_kses_post($text); ?><?php } ?>
                        <?php echo jb_link(
                            $ID = '',
                            $sub_field = true,
                            $wrapper = ['<div class="link center">', '</div>'],
                            $link_title_override = '',
                            $link_icon = ''
                        ); ?>

                    </div>
                    <div class="hero-footer mb-5">
                        <?php get_template_part('components/post-meta-news-insights'); ?>
                    </div>
                </div>



            </div>

        </section>

<?php endwhile;
endif; ?>