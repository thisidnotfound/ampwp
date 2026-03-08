<?php
// filepath: /Users/pulsecreative-jimpoulos/Local Sites/am-private-wealth-partners/app/public/wp-content/themes/am-private-wealth-partners-theme/modules/bio-cards.php

if (have_rows('bio_cards')):
    while (have_rows('bio_cards')) : the_row();

        $show_section = get_sub_field('show_section');
        $section_ID = get_sub_field('section_id');
        $bios = get_sub_field('bios');
        $background_image_ID = get_sub_field('background_image');
        $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
        $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true);
        $parallax_true = get_sub_field('background_parallax');
        $parallax = $parallax_true ? 'parallax' : '';

        $section_ID = $section_ID ? 'id="' . esc_attr($section_ID) . '"' : '';

        if ($show_section) {
?>
            <section <?php echo $section_ID; ?> class="content-module bio-cards <?php echo esc_attr($parallax); ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;">
                <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
                <div class="text-end">
                    <input type="text" id="search-input" placeholder="Search bios...">
                </div>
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

                            $has_modal = $content ? ' has-modal' : '';
                            $sanitized_title = sanitize_title($title);
                        ?>

                            <div class="card<?php echo esc_attr($has_modal); ?>" data-name="<?php echo esc_attr($sanitized_title); ?>" team-modal="<?php echo esc_attr($sanitized_title); ?>">
                                <div class="thumbnail" style="background: url(<?php echo esc_url($thumbnail_URL); ?>) no-repeat center center; background-size: cover;">
                                    <span role="img" aria-label="<?php echo esc_attr($thumbnail_ALT); ?>"></span>
                                    <?php echo $thumbnail_image; ?>
                                    <div>
                                        <div class="title">
                                            <div>
                                                <h2 class="white-text"><?php echo wp_kses_post($title); ?></h2>
                                                <?php if ($content) { ?>
                                                    <a href="?team-bio=<?php echo urlencode($sanitized_title); ?>" class="show-modal">Read Bio</a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <?php if ($content) { ?>
                                    <div class="bio-modal" team-modal="<?php echo esc_attr($sanitized_title); ?>">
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
                                                            <a href="<?php echo esc_url($linkedin); ?>" target="_blank" class="icon icons-svg linkedin">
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
<?php
    endwhile;
endif;
?>
<script>
    jQuery(document).ready(function($) {
        $(".has-modal > .thumbnail").click(function() {
            const modal = $(this).closest(".has-modal").find(".bio-modal");
            const teamBio = $(this).closest(".has-modal").attr("team-modal");

            // Update the URL with the team-bio parameter
            const newUrl = new URL(window.location);
            newUrl.searchParams.set('team-bio', teamBio);
            history.pushState(null, '', newUrl);

            modal.fadeIn();
            $("body").addClass("scroll-locked");
        });

        $(".has-modal #close-modal").click(function() {
            const modal = $(this).closest(".bio-modal");

            modal.fadeOut();
            $("body").removeClass("scroll-locked");

            // Remove the team-bio parameter from the URL
            const newUrl = new URL(window.location);
            newUrl.searchParams.delete('team-bio');
            history.replaceState(null, '', newUrl);
        });

        const urlParams = new URLSearchParams(window.location.search);
        const teamBio = urlParams.get('team-bio');

        console.log('teamBio parameter:', teamBio); // Debugging

        if (teamBio) {
            const modal = $(`[team-modal="${teamBio}"]`);
            console.log('Modal element:', modal); // Debugging

            if (modal.length) {
                // Scroll to the element
                $('html, body').animate({
                    scrollTop: modal.offset().top
                }, 500, function() {
                    // Fade in the modal after scrolling
                    modal.find('.bio-modal').fadeIn(500);
                    console.log('Modal displayed'); // Debugging
                });
            } else {
                console.log('Modal not found'); // Debugging
            }
        }
    });
</script>