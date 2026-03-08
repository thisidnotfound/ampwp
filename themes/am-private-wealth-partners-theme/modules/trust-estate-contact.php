<?php
// Contact section styled like the "A New Wealth Management Model" bio-card layout
// on /who-we-are/our-history/.

$bg_url = get_template_directory_uri() . '/images/new-wealth-mgmt-model-why-wealth-partners-bg.jpg';

$directions = 'https://www.google.com/maps/search/?api=1&query=' . rawurlencode('501 Silverside Road, Suite 4, Wilmington, Delaware');

$bio_slugs = [
	'elizabeth-king',
	'jonathan-fitzgerald',
];

$email_map = [
	'elizabeth-king' => 'beth.king@amtrust.com',
	'jonathan-fitzgerald' => 'jonathan.fitzgerald@ampwp.com',
];

$bios = [];
foreach ($bio_slugs as $slug) {
	$post = get_page_by_path($slug, OBJECT, 'bio');
	if ($post) {
		$bios[] = $post;
	}
}
?>

<div class="bg-wrap tef-contact-wrap" style="margin-bottom: -1px; background: white url(<?php echo esc_url($bg_url); ?>) center center no-repeat; background-size: cover;">
    <section id="contact" class="bio-cards content-module tef-contact">
        <div class="container-fluid px-2">
            <div class="container-flex align-items-center">
                <div class="col-12 col-lg-7 mb-5 mb-lg-0 pe-lg-5">
                    <h5 class="top-show">Contact Us</h5>
                    <div class="cards">
                        <?php foreach ($bios as $bio) {
						$title = get_the_title($bio);
						$content = get_the_content(null, false, $bio);
						$linkedin = function_exists('get_field') ? get_field('linkedin', $bio->ID) : '';
						$slug = isset($bio->post_name) ? $bio->post_name : '';
						$email = ($slug && isset($email_map[$slug])) ? $email_map[$slug] : '';
						$thumbnail_ID = get_post_thumbnail_id($bio->ID);
						$thumbnail_URL = $thumbnail_ID ? wp_get_attachment_image_url($thumbnail_ID, 'full') : '';
						$thumbnail_image = $thumbnail_ID ? wp_get_attachment_image($thumbnail_ID, 'full') : '';
						$thumbnail_ALT = $thumbnail_ID ? get_post_meta($thumbnail_ID, '_wp_attachment_image_alt', true) : '';
						$has_modal = $content ? ' has-modal' : '';
					?>
                            <div class="card<?php echo esc_attr($has_modal); ?>">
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
                                                <img id="close-modal" src="<?php echo esc_url(get_stylesheet_directory_uri()); ?>/images/close-icon.svg" alt="">
                                            </div>
                                        </div>
                                        <div class="lower">
                                            <div>
										<figure>
											<?php echo $thumbnail_image; ?>
										</figure>
										<div class="content">
											<h2><?php echo wp_kses_post($title); ?></h2>
											<div class="tef-bio-meta">
												<?php if ($linkedin) { ?>
													<a href="<?php echo esc_url($linkedin); ?>" target="_blank" rel="noopener noreferrer" class="tef-bio-meta__link tef-bio-meta__link--linkedin">LinkedIn</a>
												<?php } ?>
												<?php if ($email) { ?>
													<a href="mailto:<?php echo esc_attr($email); ?>" class="tef-bio-meta__link tef-bio-meta__link--email"><?php echo esc_html($email); ?></a>
												<?php } ?>
											</div>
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

                <div class="col-12 col-lg-5">
                    <h2 class="dark-blue-text my-0 py-0">Contact Us</h2>
                    <span class="blue-divider"></span>
                    <div class="dark-blue-text mb-0">
                        <p>Contact us to discuss trustee needs or to request a transition plan for an existing trust relationship.</p>

						<p><strong>Elizabeth “Beth” King</strong> — President, A&amp;M Trust.<br>
							<a href="mailto:beth.king@amtrust.com">beth.king@amtrust.com</a>
						</p>

						<p><strong>Jonathan Fitzgerald</strong> — Co-Founder, AMPWP; Head of Wealth Planning.<br>
							<a href="mailto:jonathan.fitzgerald@ampwp.com">jonathan.fitzgerald@ampwp.com</a>
						</p>

                        <h3 class="dark-blue-text" style="margin-top: 30px;">Location</h3>
                        <p><strong>Alvarez &amp; Marsal Trust Company, National Association</strong><br>
                            501 Silverside Road, Suite 4<br>
                            Wilmington, Delaware
                        </p>
                        <div class="link hover-animate-up link-dark-blue">
                            <a href="<?php echo esc_url($directions); ?>" target="_blank" rel="noopener noreferrer"><span class="label">Get Directions</span></a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
