<?php if (have_rows('cards_page_links')): while (have_rows('cards_page_links')) : the_row();

        $show_section = get_sub_field('show_section');
        $section_ID = get_sub_field('section_id');
        $header = get_sub_field('header');
        $text = get_sub_field('text');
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
            <section <?php echo $section_ID; ?> class="content-module cards-page-links <?php echo esc_attr($parallax); ?>" style="background-image: url(<?php echo esc_url($background_image_URL); ?>);">
                <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
                <div class="parallax-content">
                    <?php if ($header || $text) { ?>
                        <div class="section-header">
                            <?php if ($header) { ?><h2><?php echo wp_kses_post($header); ?></h2><?php } ?>
                            <?php if ($text) {
                                echo wp_kses_post($text);
                            } ?>
                        </div>

                        <div class="cards">
                        <?php } ?>
                        <?php if (have_rows('cards')): while (have_rows('cards')) : the_row();

                                $title = get_sub_field('title');
                                $text = get_sub_field('text');
                                $link_fields = get_sub_field('link');
                                $image_ID = get_sub_field('image');
                                $image_URL = wp_get_attachment_image_url($image_ID, 'full');
                                $image = wp_get_attachment_image($image_ID, 'full');
                                
                                if ($link_fields) {
                                // build link
                                $link_title = $link_fields['title'];
                                $link = $link_fields['url'];
                                $link_target = $link_fields['target'];

                                if ('' != $link_title)
                                    $link_title = $link_title;
                                else $link_title = $link;

                                if (true == $link_target)
                                    $link_target = ' target="' . $link_target . '"';
                                else $link_target = ''; ?>

                                <div class="card">
                                    <a href="<?php echo esc_url($link); ?>" <?php echo $link_target; ?> style="background: url(<?php echo esc_url($image_URL); ?>) no-repeat center center; background-size: cover;">
                                        <div class="content">
                                            <div>
                                                <?php if ($title) { ?><h2 class="white-text"><?php echo wp_kses_post($title); ?></h2><?php } ?>
                                                <?php echo wp_kses_post($text); ?>
                                                <div class="dummy-link"><span><?php echo wp_kses_post($link_title); ?></span></div>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                                <?php } ?>
                        <?php endwhile;
                        endif; ?>
                        </div>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>