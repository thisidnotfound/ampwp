<?php if (have_rows('hero_clone_hero')): while (have_rows('hero_clone_hero')) : the_row();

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
    $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true); // Retrieve the ALT text
    $links = get_sub_field('links'); ?>

        <section class="hero">
            <figure>
                <img src="<?php echo esc_url($background_image_URL); ?>" alt="<?php echo esc_attr($background_image_ALT); ?>" style="width: 100%; height: 100%; object-fit:cover; object-position: center center;">
            </figure>
            <div class="link hover-accent-left back">
                <a href="<?php echo esc_url(site_url() . '/news-insights/'); ?>">
                    <span class="label">Back To News & Insights</span>
                </a>
            </div>
            <div class="content">
                <div>
                    <?php $terms = get_the_terms(get_the_ID(), 'publication'); ?>
                    <?php if ('' != $terms) { ?>
                        <h4><?php echo $terms[0]->name; ?></h4>
                    <?php } ?>
                    <?php if ($header) { ?><h1 class="white-text <?php echo $header_font_size; ?>"><?php echo wp_kses_post($header); ?></h1><?php } ?>
                    <?php if ($links != '' || $text != '') { ?>
                    <div>
                        <?php if ($text) { ?><?php echo wp_kses_post($text); ?><?php } ?>
                        <?php while (have_rows('links')) : the_row();
                            echo jb_link(
                                $ID = '',
                                $sub_field = true,
                                $wrapper = ['<div class="link">', '</div>'],
                                $link_title_override = '',
                                $link_icon = ''
                            ); 
                        endwhile ?>
                    </div>
                    <?php } ?>
                </div>
            </div>
            <div class="hero-footer content">
                <div class="post-meta">
                    <?php $future_date = get_field('future_date');
                    
                    if ($future_date) {
                        $post_date = $future_date;
                    } else {
                        $post_date = get_the_date('c');
                    } ?>
                    
                    <time class="post-meta__date" datetime="<?php echo esc_html(date('c', strtotime($post_date))); ?>"><?php echo esc_html($post_date); ?></time>

                    <span class="separator" style="margin: 0 1rem;">|</span>

                    <?php $categories = get_the_terms(get_the_ID(), 'category');

                    if ($categories && !is_wp_error($categories)) {
                        echo '<ul class="post-meta__categories">';
                        foreach ($categories as $category) {
                            if ($category->slug !== 'featured-insight') {
                                echo '<li>' . esc_html($category->name) . '</li>';
                            }
                        }
                        echo '</ul>';
                    } ?>
                </div>
            </div>
        </section>
<?php endwhile; endif; ?>