<?php if (have_rows('content_row_single_row')): while (have_rows('content_row_single_row')) : the_row();

        $show_section = get_sub_field('show_section');
        $section_ID = get_sub_field('section_id');
        $content_direction = get_sub_field('content_direction');
        $header = get_sub_field('header');
        $text = get_sub_field('text');
        $add_blue_divider = get_sub_field('add_blue_divider');
        $image_ID = get_sub_field('image');
        $image = wp_get_attachment_image($image_ID, 'full');

        $image_ID_mobile = get_sub_field('image_mobile');
        $image_mobile = wp_get_attachment_image($image_ID_mobile, 'full');


        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
        $text_color = get_sub_field('text_color');
        $background_video = get_sub_field('background_video');
        $parallax_true = get_sub_field('background_parallax');

        if ($parallax_true == true) {
            $parallax = 'parallax';
        } else {
            $parallax = '';
        }
        if ($section_ID) {
            $section_ID = 'id="' . $section_ID . '"';
        } else {
            $section_ID = '';
        }

        if (true == $add_blue_divider) {
            $add_blue_divider = '<span class="blue-divider"></span>';
        } else {
            $add_blue_divider = '';
        }

        if ($background_video) {
            $background_video_class = ' video-active';
        } else {
            $background_video_class = '';
        }

        if (true == $show_section) { ?>
            <section <?php echo $section_ID; ?>class="content-module content-image-single-row <?php if (!$background_video) {
                                                                                                    echo esc_attr($parallax);
                                                                                                } ?>"
                <?php if (!$background_video) {
                    echo 'style="background: url(' . esc_url($background_image_URL) . ') no-repeat center top; background-size: cover;"';
                } ?>>

                <?php if ($background_video) { ?>

                    <span class="video-container">
                        <span class="bg<?php echo $background_video_class; ?> mix-blend-multiply" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;"></span>

                        <video autoplay muted loop playsinline>
                            <?php if ($background_video) { ?>
                                <source src="<?php echo esc_url($background_video); ?>" type="video/mp4"><?php } ?>
                            Your browser does not support the video tag.
                        </video>
                    </span>
                <?php } ?>
                <div>
                    <div class="row <?php echo $content_direction; ?>">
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
                                    <?php if ($header) { ?><h2 class="<?php echo esc_attr($text_color); ?>-text"><?php echo $header; ?></h2><?php } ?>
                                    <div class="<?php echo esc_attr($text_color); ?>-text">
                                        <?php echo wp_kses_post($text); ?>
                                    </div>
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
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>