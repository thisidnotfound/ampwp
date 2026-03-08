<?php if (have_rows('bio_cards')): while (have_rows('bio_cards')) : the_row();

        $show_section = get_sub_field('show_section');
        $section_ID = get_sub_field('section_id');
        $bios = get_sub_field('bios');
        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
        $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true);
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
            <section <?php echo $section_ID; ?>class="content-module bio-cards <?php echo esc_attr($parallax); ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;">
                <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
                <div>
                    <div class="cards">
                        <?php foreach ($bios as $bio) {
                            $title = get_the_title($bio);
                            $content = get_the_content(null, false, $bio);
                            $linkedin = get_field('linkedin', $bio);
                            $thumbnail_ID = get_post_thumbnail_id($bio);
                            $thumbnail_URL = wp_get_attachment_image_url($thumbnail_ID, 'full');
                            $thumbnail_image = wp_get_attachment_image($thumbnail_ID, 'full');
                            $thumbnail_ALT = get_post_meta($thumbnail_ID, '_wp_attachment_image_alt', true);

                            if ($content) {
                                $has_modal = ' has-modal';
                            } ?>

                            <div class="card<?php echo $has_modal; ?>">
                                <div class="thumbnail" style="background: url(<?php echo esc_url($thumbnail_URL); ?>) no-repeat center center; background-size: cover;">
                                    <span role="img" aria-label="<?php echo esc_attr($thumbnail_ALT); ?>"></span>
                                    <?php echo $thumbnail_image; ?>
                                    <div>
                                        <div class="title">
                                            <div>
                                                <h2 class="white-text"><?php echo wp_kses_post($title); ?></h2>
                                                <?php if ($content) { ?>
                                                    <span class="show-modal">Read Bio</span>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($content) { ?>
                                    <div class="bio-modal">
                                        <div class="upper">
                                            <div>
                                                <img id="close-modal" src="<?php echo get_stylesheet_directory_uri(); ?>/images/close-icon.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="lower">
                                            <div>
                                                <figure>
                                                    <?php echo $thumbnail_image; ?>
                                                    <?php if ($linkedin) { ?>
                                                    <div class="social-links">
                                                        <a href="<?php echo $linkedin; ?>" target="_blank" class="icon icons-svg linkedin">
                                                            <svg id="XMLID_801_" xmlns="http://www.w3.org/2000/svg" width="23.78" height="23.728" viewBox="0 0 23.78 23.728">
                                                                <path id="XMLID_802_" d="M10.084,99.73H5.311a.384.384,0,0,0-.384.384V115.45a.384.384,0,0,0,.384.384h4.774a.384.384,0,0,0,.384-.384V100.114A.384.384,0,0,0,10.084,99.73Z" transform="translate(-4.549 -92.106)" fill="#fff"></path>
                                                                <path id="XMLID_803_" d="M3.15.341A3.147,3.147,0,1,0,6.3,3.488,3.152,3.152,0,0,0,3.15.341Z" transform="translate(0 -0.341)" fill="#fff"></path>
                                                                <path id="XMLID_804_" d="M115.709,94.761a5.607,5.607,0,0,0-4.194,1.761v-1a.384.384,0,0,0-.384-.384H106.56a.384.384,0,0,0-.384.384v15.336a.383.383,0,0,0,.384.384h4.763a.383.383,0,0,0,.384-.384v-7.588c0-2.557.695-3.553,2.477-3.553,1.941,0,2.1,1.6,2.1,3.685v7.456a.383.383,0,0,0,.384.384h4.765a.383.383,0,0,0,.384-.384V102.45C121.811,98.648,121.086,94.761,115.709,94.761Z" transform="translate(-98.031 -87.518)" fill="#fff"></path>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                    <?php } ?>
                                                </figure>
                                                <div class="content">
                                                    <h2><?php echo wp_kses_post($title); ?></h2>
                                                    <?php echo wpautop(wp_kses_post($content)); ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>