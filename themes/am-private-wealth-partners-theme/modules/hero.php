<?php if (have_rows('hero')): while (have_rows('hero')) : the_row();
    $show_section = get_sub_field('show_section');
    $section_ID = get_sub_field('section_id');
    $label = get_sub_field('label');
    $header = get_sub_field('header');
    $text = get_sub_field('text');
    $link = get_sub_field('link');
    $link_two = get_sub_field('link_two');
    $image_ID = get_sub_field('image');
    $image = wp_get_attachment_image($image_ID, 'full');
    $background_image_ID = get_sub_field('background_image');
    $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');

    if ($section_ID) {
        $section_ID = 'id="' . $section_ID . '" ';
    } else {
        $section_ID = '';
    }

    if ($header) {
        $header = $header;
    } else {
        $header = get_the_title();
    }

    $text_color = get_sub_field('text_color');
    $parallax_true = get_sub_field('background_parallax');
    if ($parallax_true) {
        $parallax = 'parallax';
    } else {
        $parallax = '';
    }

    if ('' != $show_section) { ?>
        <section <?php echo $section_ID; ?>class="hero">
            <figure class="<?php echo esc_attr($parallax); ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;">
                <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
            </figure>
            <div class="content">
                <div>
                    <div>
                        <span class="eyebrow font-size-18 line-height-24 letter-spacing-400 text-light-blue text-uppercase mb-3"><?php echo get_the_title(); ?></span>
                        <?php if ($header) { ?><h1 class="<?php echo wp_kses_post($text_color); ?>-text"><?php echo wp_kses_post($header); ?></h1><?php } ?>
                        <?php if ($text) { ?><div class="<?php echo wp_kses_post($text_color); ?>-text m-0 wysiwyg"><?php echo wp_kses_post($text); ?></div><?php } ?>

                        <?php if (have_rows('links')): ?>
                            <div class="links" >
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
                        <?php endif; ?>
                    </div>

                    <figure>
                        <?php echo $image; ?>
                    </figure>
                </div>
            </div>
        </section>
    <?php } ?>
<?php endwhile;
endif; ?>