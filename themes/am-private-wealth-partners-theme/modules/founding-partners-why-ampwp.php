<div class="bg-wrap" style="margin-bottom: -1px;background: white url(<?php echo get_template_directory_uri(); ?>/images/new-wealth-mgmt-model-why-wealth-partners-bg.jpg) center center no-repeat; background-size: cover;">
    <section id="aNewWealthManagementModel" class="bio-cards content-module">
        <div class="container-fluid px-2">
            <div class="container-flex align-items-center">

                <?php $bios = get_sub_field('bio_select');

                if ($bios) { ?>
                    <div class="col-12 col-lg-8 mb-5 mb-lg-0 pe-lg-5">
                        <h5 class="top-show">The Founding Partners</h5>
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
                        <h5 class="bottom-show">The Founding Partners</h5>
                    </div>
                <?php } ?>

                <div class="col-12 col-lg-4">
                    <?php 
                        $title = get_sub_field('founding_partners_section_title');
                        $text = get_sub_field('founding_partners_section_text');
                    ?>
                    <h2 class="dark-blue-text my-0 py-0">
                        <?php echo $title; ?>
                    </h2>
                    <span class="blue-divider"></span>
                    <div class="dark-blue-text mb-0">
                        <?php echo $text; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>

    
    <section id="whyPWPanimated" class="bio-cards content-module pt-0 pt-lg-5 mt-lg-5 why-ampwp-animated">
        <div class="container-fluid px-2">
            <div class="container-flex align-items-center">
                <div class="col-12 col-lg-4 mb-5 mb-lg-0">
                    <h2 class="dark-blue-text my-0 py-0">
                        <?php $founders_why_section_title = get_sub_field('founders_why_section_title'); ?>
                        <?php echo $founders_why_section_title; ?>

                    </h2>
                    <span class="blue-divider"></span>


                </div>
                <div class="col-12 col-lg-7">
                    <img class="d-none" style="max-width: 100%;" src="<?php echo get_template_directory_uri(); ?>/wp-content/themes/am-private-wealth-partners-theme/images/ampwp-why-graphic.svg" alt="1. Legacy of Excellence: We build on the decades of experience and trust that A&amp;M has cultivated as a leading advisor in the toughest circumstances. 2. Talent and Alignment. 3. Financial Resources 
&amp; Long-Term Horizon: With substantial financial resources and a long-term investment perspective, we are well-positioned to attract top financial advisors and deliver world-class service. 4. Fiduciary Commitment: The emphasis is on providing advice, not selling products. The firm is dedicated to acting in clients’ best interests.">

                    <div class="animate-wrap">
                        <div class="text-block text-block--1">
                            <div class="d-flex align-items-center mb-2">
                                <span class="font-bold">01</span>
                                <span class="bg-dark-blue ms-3 short-border">
                                </span>
                            </div>
                            <h3 class="font-size-21 line-height-23 font-bold mt-0 mb-4">
                                Legacy of Excellence

                            </h3>
                            <p class="dark-blue-text mb-5 mb-lg-0 font-size-19 line-height-23">
                                We build on the decades of experience and trust that A&M has cultivated as a leading advisor in the toughest circumstances. </p>
                        </div>
                        <div class="text-block text-block--2">
                            <div class="d-flex align-items-center mb-2">
                                <span class="font-bold">02</span>
                                <span class="bg-dark-blue ms-3 short-border">
                                </span>
                            </div>

                            <h3 class="font-size-21 line-height-23 font-bold mt-0 mb-4">
                                Integrated Approach


                            </h3>
                            <p class="dark-blue-text mb-5 mb-lg-0 font-size-19 line-height-23">
                                AMPWP, in coordination with our affiliates or others, can connect planning, tax, investment policy, and fiduciary governance so strategies are coordinated and actionable.</p>

                        </div>

                        <div class="text-block text-block--3">

                            <div class="d-flex align-items-center mb-2">
                                <span class="font-bold">03</span>
                                <span class="bg-dark-blue ms-3 short-border">
                                </span>
                            </div>
                            <h3 class="font-size-21 line-height-23 font-bold mt-0 mb-4">
                                Financial Resources<br>
                                &amp; Long-Term Horizon

                            </h3>
                            <p class="dark-blue-text mb-5 mb-lg-0 font-size-19 line-height-23">
                                With substantial financial resources and a long-term investment perspective, we are well-positioned to attract top financial advisors and professionals to deliver world-class service.</p>

                        </div>
                        <div class="text-block text-block--4">

                            <div class="d-flex align-items-center mb-2">
                                <span class="font-bold">04</span>
                                <span class="bg-dark-blue ms-3 short-border">
                                </span>
                            </div>
                            <h3 class="font-size-21 line-height-23 font-bold mt-0 mb-4">
                                Fiduciary Commitment


                            </h3>
                            <p class="dark-blue-text mb-0 font-size-19 line-height-23">
                                The emphasis is on providing advice, not selling products. The firm is dedicated to acting in clients’ best interests.</p>
                        </div>
                        <div class="center-wrap d-none d-md-block">
                            <svg class="d-block h-100 w-100 graph-base" style="z-index: 0; position: relative;" xmlns="http://www.w3.org/2000/svg" width="437" height="437" viewBox="0 0 437 437">
                                <g transform="translate(-864 -2602)">
                                    <path d="M9.5,0,19,16H0Z" transform="translate(933.125 2696.061) rotate(-45)" fill="#0e3252" />
                                    <path d="M9.5,0,19,16H0Z" transform="translate(946.561 2956.462) rotate(-135)" fill="#2a5b78" />
                                    <path d="M9.5,0,19,16H0Z" transform="matrix(0.656, 0.755, -0.755, 0.656, 1225.68, 2682.625)" fill="#3a82b9" />
                                    <path d="M9.5,0,19,16H0Z" transform="translate(1238.145 2942.122) rotate(131)" fill="#2f6ea1" />
                                    <circle cx="218.5" cy="218.5" r="218.5" transform="translate(864 2602)" fill="#4f8abe" opacity="0.079" />
                                </g>
                            </svg>
                            <img class="d-block graph-center" src="<?php echo get_template_directory_uri(); ?>/images/why-ampwp-animate/why-ampwp-graph-center.svg" alt="">

                        </div>


                    </div>
                </div>
            </div>

        </div>

    </section>
</div>