<?php if (have_rows('hero_carousel')): while (have_rows('hero_carousel')) : the_row();

        $show_section = get_sub_field('show_section');

        if ('' != $show_section) { ?>
            <style>
                .fade-text h1,
                .fade-text .play-link {
                    opacity: 0;
                    transition: opacity 1.5s;
                }

                .width-wrapper {
                    width: 95%;
                    max-width: 1200px;
                }

                .vimeo-container {
                    position: absolute;
                    top: 0;
                    left: 0;
                    z-index: -1;
                    opacity: 0;
                    transition: opacity 1.5s ease;

                }

                .video-wrapper {
                    position: relative;
                    height: 0;
                    width: 100%;
                    padding-top: 56.25%;
                }

                .video-wrapper iframe {
                    position: absolute;
                    height: 100%;
                    width: 100%;
                    top: 0;
                    right: 0;
                    bottom: 0;
                    left: 0;
                }

                .fade-text .vimeo-container {

                    opacity: 1.0;
                    z-index: 0;

                }

                .fade-text .video-wrapper iframe {
                    background-color: #000;
                    transition: background-color 1.5s ease;
                }

                @media (min-width:768px) {
                    .width-wrapper {
                        width: 768px;
                    }
                }
            </style>

            <section class="hero-carousel">
                <div class="splide">
                    <div class="splide__track">
                        <ul class="splide__list">
                            <?php if (have_rows('slides')): ?>
                                <?php while (have_rows('slides')) : the_row();

                                    $label = get_sub_field('label');
                                    $header = get_sub_field('header');
                                    $background_image_ID = get_sub_field('background_image');
                                    $background_image_URL = wp_get_attachment_image_url($background_image_ID, 'full');
                                    $background_image_ALT = get_post_meta($background_image_ID, '_wp_attachment_image_alt', true);
                                    $background_video = get_sub_field('background_video');
                                    $iframe_playback = get_sub_field('iframe_playback');
                                    $vimeo_video_url = get_sub_field('vimeo_video_url');

                                    if ($background_video) {
                                        $background_video_class = ' video-active';
                                    } else {
                                        $background_video_class = '';
                                    } ?>

                                    <li class="splide__slide">
                                        <div class="content">
                                            <div>
                                                <?php if ($label) { ?><h5 class="white-text"><?php echo wp_kses_post($label); ?></h5><?php } ?>
                                                <?php if ($header) { ?><h1 class="white-text"><?php echo wp_kses_post($header); ?></h1><?php } ?>
                                                <?php if ($iframe_playback) { ?>
                                                    <div class="slide-content">
                                                        <div class="link center">
                                                            <a href="#" class="play-link" data-vimeo-url="<?php echo esc_url(get_sub_field('vimeo_video_url')); ?>"><span>Play Video</span></a>
                                                        </div>

                                                        <div class="vimeo-container d-flex h-100 w-100 align-items-center justify-content-center">
                                                            <!-- avoid black bars on top, wrap width and use 100% on .video-wrapper -->
                                                            <div class="width-wrapper mx-auto">
                                                                <div class="video-wrapper mt-4">
                                                                    <iframe src="" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                <?php } else { ?>
                                                    <?php echo jb_link(
                                                        $ID = '',
                                                        $sub_field = true,
                                                        $wrapper = ['<div class="link center">', '</div>'],
                                                        $link_title_override = '',
                                                        $link_icon = ''
                                                    ); ?>
                                                <?php } ?>
                                            </div>
                                        </div>
                                        <figure class="bg<?php echo $background_video_class; ?>" style="background: url(<?php echo esc_url($background_image_URL); ?>) no-repeat center center; background-size: cover;">
                                            <span role="img" aria-label="<?php echo esc_attr($background_image_ALT); ?>"></span>
                                        </figure>

                                        <?php if ($background_video) { ?>
                                            <span class="video-container">
                                                <video autoplay muted loop playsinline>
                                                    <?php if ($background_video) { ?>
                                                        <source src="<?php echo $background_video; ?>" type="video/mp4"><?php } ?>
                                                    Your browser does not support the video tag.
                                                </video>
                                            </span>
                                        <?php } ?>
                                    </li>


                                <?php endwhile; ?>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <ul class="splide__pagination"></ul>
                </div>
            </section>
        <?php } ?>
<?php endwhile;
endif; ?>