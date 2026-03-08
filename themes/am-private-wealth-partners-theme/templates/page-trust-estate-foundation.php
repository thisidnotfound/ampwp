<?php
/*
Template Name: Trust, Estate & Foundation Services
Template Post Type: page
*/
get_header(); 

/* To do: build ACF version */

$hero_bg = site_url('/wp-content/uploads/2026/02/trust-hero-5.png');
$hero_video = site_url('/wp-content/uploads/2026/02/a038c04d-61b6-4e80-864f-90440a0e6f26.mp4');
$logo_id = get_theme_mod('logo_header', '');
$logo_alt = get_bloginfo('name');
$services_intro = 'Working with you and your advisors, we help operationalize your wealth transfer plan and administer it in alignment with your intentions and governing documents.';

$cards = [
    [
        'title' => 'Trustee Services',
        'text' => 'Continuity, objectivity, and disciplined trust administration aligned to your governing documents.',
        'href' => '#trustee-services',
        'image' => site_url('/wp-content/uploads/2024/10/Why-choose-AM-Private-Wealth.jpg'),
    ],
    [
        'title' => 'Estate Settlement Services',
        'text' => 'Practical support to keep administration steps, filings, and timelines on track.',
        'href' => '#estate-settlement-services',
        'image' => site_url('/wp-content/uploads/2024/10/Hero-Why-AMPWP.jpg'),
    ],
    [
        'title' => 'Foundation Services',
        'text' => 'Lifecycle support from formation through ongoing governance, compliance, and operations.',
        'href' => '#foundation-services',
        'image' => site_url('/wp-content/uploads/2024/10/your-wealth-your-future-your-way-slider-bg-scaled-e1729361120109.jpg'),
    ],
    [
        'title' => 'Real Estate and Closely Held Businesses',
        'text' => 'Oversight for complex, concentrated assets that do not fit neatly into a custody statement.',
        'href' => '#real-estate-closely-held',
        'image' => site_url('/wp-content/uploads/2024/10/Family-Offices-Background.jpg'),
    ],
    [
        'title' => 'Agency Services & Specialized Fiduciary Roles',
        'text' => 'Professional administration and coordination without appointing a corporate trustee or executor.',
        'href' => '#agency-services',
        'image' => site_url('/wp-content/uploads/2024/10/our-process-background.jpg'),
    ],
    [
        'title' => 'Private Trust Company Services',
        'text' => 'Design, formation coordination, implementation, and sustainable long-term administration.',
        'href' => '#private-trust-company',
        'image' => site_url('/wp-content/uploads/2024/10/Because-Experience-Matters-Background-e1729275647995.jpg'),
    ],
];

$sections = [
    [
        'id' => 'trustee-services',
        'title' => 'Trustee Services',
        'copy' => "We can serve as sole or co-trustee, providing continuity, objectivity, and disciplined administration. Where appropriate, we can also serve within directed structures, coordinating closely with designated investment and distribution decision-makers.",
        'bg' => site_url('/wp-content/uploads/2024/10/Why-choose-AM-Private-Wealth.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/AMTrustCompany_Logo_White.png'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'estate-settlement-services',
        'title' => 'Estate Settlement Services',
        'copy' => "We support families throughout the administration process, helping ensure assets are identified, valued, and administered in accordance with the estate plan. Our work includes coordinating with counsel and tax advisors to keep key steps, filings, and timelines on track.",
        'bg' => site_url('/wp-content/uploads/2024/10/Hero-Why-AMPWP.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/Estate_Settlement.png'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
    [
        'id' => 'foundation-services',
        'title' => 'Foundation Services',
        'copy' => "We help families and advisors manage a foundation's lifecycle, from formation support through ongoing administration. This may include governance support, grantmaking administration, compliance coordination, and day-to-day operational oversight, depending on the structure and needs.",
        'bg' => site_url('/wp-content/uploads/2024/10/your-wealth-your-future-your-way-slider-bg-scaled-e1729361120109.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/Foundation_Services.png'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'real-estate-closely-held',
        'title' => 'Real Estate and Closely Held Businesses',
        'copy' => "Many fiduciary situations involve assets that do not fit neatly into a custody statement. We have experience overseeing complex, concentrated assets, including real estate, operating businesses, private investments, and other unique holdings, in coordination with management teams and outside advisors.",
        'bg' => site_url('/wp-content/uploads/2024/10/Family-Offices-Background.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/Real-Estate-and-Closely-Held-Businesses.png'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
    [
        'id' => 'agency-services',
        'title' => 'Agency Services & Specialized Fiduciary Roles',
        'copy' => "Some families want professional fiduciary support without appointing a corporate trustee or executor. In those cases, we can serve as agent, providing administration, recordkeeping, disbursement support, and coordination with advisors to reduce the operational burden on the named fiduciaries.\n\nWe can also support specialized roles in modern governance frameworks, including trust protector, distribution adviser, investment oversight roles, or board and entity-related fiduciary positions, as permitted and appropriate.",
        'bg' => site_url('/wp-content/uploads/2024/10/our-process-background.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/Agency-Services-and-Specialized-Fiduciary.png'),
        'row_class' => 'row image-content',
        'theme' => 'dark',
    ],
    [
        'id' => 'private-trust-company',
        'title' => 'Private Trust Company Services',
        'copy' => "For families considering a private trust company, we support planning and design, entity formation coordination, implementation, and ongoing administration. We help families establish clear governance, operating procedures, and a sustainable oversight model that endures across generations.",
        'bg' => site_url('/wp-content/uploads/2024/10/Because-Experience-Matters-Background-e1729275647995.jpg'),
        'image' => site_url('/wp-content/uploads/2026/02/AMTrustCompany_Logo_White.png'),
        'row_class' => 'row content-image',
        'theme' => 'dark',
    ],
];

$items = [
	[
		'num' => '01',
		'title' => 'A&M Network',
		'copy' => 'Built within the Alvarez & Marsal ecosystem, we draw on the expertise of our colleagues to help oversee and coordinate the administration of complex assets and structures, including real estate and closely held businesses across industries.',
	],
	[
		'num' => '02',
		'title' => 'Experience and Expertise',
		'copy' => 'Our team members have extensive experience managing all aspects of trusts, estates, and foundations, as well as a wide range of asset types.',
	],
	[
		'num' => '03',
		'title' => 'Client Service and Responsiveness',
		'copy' => 'We have a client-first approach and pride ourselves on providing proactive, thoughtful, and responsive client service. We have an unwavering commitment to exceeding client expectations.',
	],
	[
		'num' => '04',
		'title' => 'Delaware Platform',
		'copy' => 'Headquartered in Wilmington, Delaware, we leverage a leading trust jurisdiction for flexibility and long-term planning.',
	],
	[
		'num' => '05',
		'title' => 'Flexible Framework',
		'copy' => 'Customized structures tailored to our clients, not us. We can serve in a range of fiduciary roles when our clients need us.',
	],
	[
		'num' => '06',
		'title' => 'Independence and Continuity',
		'copy' => 'Decisions are made impartially, and administration is maintained across generations, regardless of family circumstances and aging/retiring individual trustees.',
	],
];

$insights_index = site_url('/news-insights/');

$insightcards = [
    [
        'title' => "Beth's Visionary Piece",
        'text' => 'Exploring the future of fiduciary services and wealth stewardship in an evolving landscape.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2024/12/A-Vision-For-AMPWP@2x-scaled.jpg'),
    ],/*
    [
        'title' => 'Legacy Book',
        'text' => 'A standard work product approach to documenting and preserving family legacy across generations.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2024/12/AMPWP_TL_Clients-First@2x-scaled.jpg'),
    ],*/
    [
        'title' => 'Top 10 Differentiators',
        'text' => 'What sets A&M Trust apart in the competitive landscape of fiduciary services.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/01/AMPWP_The-Future-of-Wealth-Advisors@2x.jpg'),
    ],
    [
        'title' => 'Naming an Executor – One of the Most Important Decisions You Will Make',
        'text' => 'Understanding the critical role of executor selection and its impact on estate administration.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/02/High-Net-Worth-Clients@2x.jpg'),
    ],
    [
        'title' => 'Estate Trust Readiness Survey',
        'text' => 'Assess your preparedness and identify opportunities for optimal trust and estate planning.',
        'href' => $insights_index,
        'image' => site_url('/wp-content/uploads/2025/03/AMPWPW_Bond-Management@2x.jpg'),
    ],
];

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

<style>
    /* Template-local hero video background */
    #trust-estate-foundation-hero > figure {
        overflow: hidden;
        background-color: #0C294C;
    }
    #trust-estate-foundation-hero .tef-hero-video {
        position: absolute;
        inset: 0;
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center;
        opacity: 0.42;
        filter: blur(2px);
        transform: scale(1.06);
        will-change: transform, filter;
    }
    #trust-estate-foundation-hero .tef-hero-video-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(90deg, rgba(0, 0, 0, 0.62) 0%, rgba(0, 0, 0, 0.42) 55%, rgba(0, 0, 0, 0.22) 100%);
        pointer-events: none;
    }
</style>

<main>
<section id="trust-estate-foundation-hero" class="hero">
	<figure>
		<video class="tef-hero-video" src="<?php echo esc_url($hero_video); ?>" autoplay muted loop playsinline webkit-playsinline preload="metadata" poster="<?php echo esc_url($hero_bg); ?>" aria-hidden="true" disablepictureinpicture>
			<source src="<?php echo esc_url($hero_video); ?>" type="video/mp4">
		</video>
		<div class="tef-hero-video-overlay" aria-hidden="true"></div>
		<span role="img" aria-label="Trust, Estate, and Foundation Services"></span>
	</figure>
    <div class="content">
        <div>
            <div>
                <h1 class="white-text">Trust, Estate, &amp; Foundation Services</h1>
                <div class="white-text m-0 wysiwyg">
                    <p class="font-size-24 line-height-36">Modern fiduciary expertise to help steward your wealth and legacy across generations.</p>
                    <p>Drawing on Alvarez &amp; Marsal's fiduciary heritage, our trust and estate professionals help families and their advisors administer complex fiduciary structures with clarity, discretion, and continuity. We serve in a range of fiduciary capacities, including trustee, executor, agent, manager, director, investment adviser, and trust protector, tailoring each engagement to the family's governance, assets, and objectives.</p>
                </div>
                <div class="links">
                    <div class="link">
                        <a href="#services"><span class="label">Explore Our Services</span></a>
                    </div>
                </div>
            </div>
			<figure class="tef-hero-logo" aria-hidden="true">
			
				<img src="/wp-content/uploads/2026/02/AMTrustCompany_Logo_White.png">
			</figure>
            
        </div>
    </div>
</section>

<section id="services" class="content-module cards-page-links">
    <div>
        <div class="section-header">
            <h2>What We Do</h2>
            <p><?php echo esc_html($services_intro); ?></p>
        </div>

        <div class="cards">
            <?php foreach ($cards as $card) {
                $img = esc_url($card['image']);
                $href = esc_url($card['href']);
                $title = wp_kses_post($card['title']);
                $text = wp_kses_post($card['text']);
                $target = ltrim($card['href'], '#');
            ?>
                <div class="card">
                    <a class="tef-service-card" href="<?php echo $href; ?>" data-tef-target="<?php echo esc_attr($target); ?>" aria-controls="<?php echo esc_attr($target); ?>" aria-expanded="false" style="background: url(<?php echo $img; ?>) no-repeat center center; background-size: cover;">
                        <div class="content">
                            <div>
                                <h2 class="white-text"><?php echo $title; ?></h2>
                                <p class="white-text"><?php echo $text; ?></p>
                                <div class="dummy-link"><span>Learn More</span></div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php } ?>
        </div>
    </div>
</section>

<?php 
foreach ($sections as $s) {
    $id = esc_attr($s['id']);
    $title = wp_kses_post($s['title']);
    $bg = esc_url($s['bg']);
    $image = esc_url($s['image']);
    $row_class = esc_attr($s['row_class']);
    $theme = ($s['theme'] === 'light') ? 'theme-light' : 'theme-dark';
    $copy = wp_kses_post(wpautop($s['copy']));
    ?>
    <section id="<?php echo $id; ?>" class="content-module content-image-single-row tef-panel tef-panel--collapsed <?php echo esc_attr($theme); ?>" data-tef-panel="<?php echo $id; ?>" aria-hidden="true" style="background: url(<?php echo $bg; ?>) no-repeat center top; background-size: cover; max-height: 0;">
        <div>
            <div class="<?php echo $row_class; ?>">
                <figure>
                    <img src="<?php echo $image; ?>" alt="" loading="lazy" decoding="async">
                </figure>
                <div class="content">
                    <div>
                        <div>
                            <h2><?php echo $title; ?></h2>
                            <?php echo $copy; ?>
                            <div class="link hover-animate-up">
                                <a href="#contact"><span class="label">Contact Us</span></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
}
?>


<section id="insights" class="content-module cards-page-links tef-insights-carousel">
    <div>
        <div class="section-header">
            <h2>Insights</h2>
        </div>

        <div class="splide" id="splide-tef-insights" aria-label="Insights">
            <div class="splide__track">
                <ul class="splide__list">
                    <?php foreach ($insightcards as $insightcard) {
                        $img = esc_url($insightcard['image']);
                        $href = esc_url($insightcard['href']);
                        $title = wp_kses_post($insightcard['title']);
                        $text = wp_kses_post($insightcard['text']);
                    ?>
                        <li class="splide__slide">
                            <div class="card">
                                <a href="<?php echo $href; ?>" style="background: url(<?php echo $img; ?>) no-repeat center center; background-size: cover;">
                                    <div class="content">
                                        <div>
                                            <h2 class="white-text"><?php echo $title; ?></h2>
                                            <p class="white-text"><?php echo $text; ?></p>
                                            <div class="dummy-link"><span>Read More</span></div>
                                        </div>
                                    </div>
                                </a>
                            </div>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var el = document.querySelector('#splide-tef-insights');
        if (!el || !window.Splide) return;

        new Splide('#splide-tef-insights', {
            type: 'slide',
            perPage: 3,
            perMove: 1,
            gap: '25px',
            pagination: true,
            arrows: true,
            rewind: true,
            breakpoints: {
                1024: { perPage: 2 },
                767: { perPage: 1 }
            }
        }).mount();
    });
</script>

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

</main>

<?php get_footer(); ?>
