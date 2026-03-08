<?php if (have_rows('content_row_multi_row')): while (have_rows('content_row_multi_row')) : the_row();

        $show_section = get_sub_field('show_section');

        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
        $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true);
        $parallax_true = get_sub_field('background_parallax');

        if ($parallax_true == true) {
            $parallax = 'parallax';
        } else {
            $parallax = '';
        }


        if (true == $show_section) { ?>
            <section class="content-module content-row-multi-row <?php echo esc_attr($parallax); ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center top; background-size: cover;">
                <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
                <div>
                    <?php if (have_rows('rows')): while (have_rows('rows')) : the_row();
                            $section_ID = get_sub_field('section_id');
                            $content_direction = get_sub_field('content_direction');
                            $add_blue_divider = get_sub_field('add_blue_divider');
                            $header = get_sub_field('header');
                            $text = get_sub_field('text');
                            $image_ID = get_sub_field('image');
                            $image = wp_get_attachment_image($image_ID, 'full');

                            $image_ID_mobile = get_sub_field('image_mobile');
                            $image_mobile = wp_get_attachment_image($image_ID_mobile, 'full');

                            if ($section_ID) {
                                $section_ID = 'id="' . $section_ID . '"';
                            } else {
                                $section_ID = '';
                            }

                            if (true == $add_blue_divider) {
                                $add_blue_divider = '<span class="blue-divider"></span>';
                            } else {
                                $add_blue_divider = '';
                            } ?>

                            <div <?php echo $section_ID; ?>class="row <?php echo $content_direction; ?>">
                                <figure>
                                    <?php if ($image_mobile) { ?>
                                        <div class="d-none d-md-block">
                                            <?php echo $image; ?>
                                        </div>
                                        <div class="d-md-none">
                                            <?php echo  $image_mobile; ?>
                                        </div>
                                    <?php } else { ?>
                                        <?php echo $image; ?>
                                    <?php }  ?>
                                </figure>
                                <div class="content">
                                    <div>
                                        <div>
                                            <?php if ($header) { ?><h2><?php echo wp_kses_post($header); ?></h2><?php } ?>
                                            <?php echo wp_kses_post($text); ?>
                                            <?php echo $add_blue_divider; ?>
                                            <?php echo jb_link(
                                                $ID = '',
                                                $sub_field = true,
                                                $wrapper = ['<div class="link">', '</div>'],
                                                $link_title_override = '',
                                                $link_icon = ''
                                            ); ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                    <?php endwhile;
                    endif; ?>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>