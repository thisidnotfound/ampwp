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
                    <?php echo do_shortcode('[ajax_load_more id="biomodalgrid" loading_style="infinite fading-blocks" container_type="div" css_classes="cards" target="biomodals" filters="true" filters_scroll="true" filters_scrolltop="100" filters_debug="true" preloaded="true" preloaded_amount="20" seo="true" theme_repeater="bio-modals.php" post_type="bio" orderby="menu_order" pause="true" images_loaded="true" progress_bar="true" progress_bar_color="4F8ABE" no_results_text="No more Team found."]') ?>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>