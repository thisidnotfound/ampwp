<?php if (have_rows('content_row_bios')): while (have_rows('content_row_bios')) : the_row();

        $show_section = get_sub_field('show_section');
        $section_ID = get_sub_field('section_id');
        $content_direction = get_sub_field('content_direction');
        $header = get_sub_field('header');
        $text = get_sub_field('text');
        $bios = get_sub_field('bios');
        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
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

        if (true == $show_section) { ?>
            <section <?php echo $section_ID; ?>class="content-module content-row-bios <?php echo esc_attr($parallax); ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;">
                <div>
                    <div class="row <?php echo $content_direction; ?>">
                        <div class="bios">
                            <?php if ($bios) {
                                foreach ($bios as $bio_ID) {
                                    $thumbnail = get_the_post_thumbnail($bio_ID, 'full');
                                    $title = get_the_title($bio_ID); ?>
                                    <a class="bio" href="<?php echo get_permalink($bio_ID); ?>">
                                        <figure>
                                            <?php echo $thumbnail; ?>
                                        </figure>
                                        <?php if ($title) { ?><h5><?php echo $title; ?></h5><?php } ?>
                                    </a>
                            <?php }
                            } ?>
                        </div>
                        <div class="content">
                            <div>
                                <div>
                                    <?php if ($header) { ?><h2><?php echo $header; ?></h2><?php } ?>
                                    <?php echo $text; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>