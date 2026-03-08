<?php
// Hardcoded hero for the Trust, Estate & Foundation landing page.
// Uses the same markup + classes as the standard ACF hero module so styling
// matches pages like /who-we-serve/family-offices/.

$hero_bg = site_url('/wp-content/uploads/2024/10/Hero-Why-AMPWP.jpg');

$logo_id = get_theme_mod('logo_header', '');
$logo_alt = get_bloginfo('name');
?>
<section id="trust-estate-foundation-hero" class="hero">
    <figure style="background: url(<?php echo esc_url($hero_bg); ?>) no-repeat center center; background-size: cover;">
        <span role="img" aria-label="Trust, Estate, and Foundation Services"></span>
    </figure>
    <div class="content">
        <div>
            <div>
                <h1 class="white-text">Trust, Estate, &amp; Foundation Services</h1>
                <div class="white-text m-0 wysiwyg">
                    <p class="font-size-24 line-height-36">Modern fiduciary expertise to help steward your wealth and legacy across generations</p>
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
