<?php
// Two-column "Why A&M Trust" layout (no graphic) with the same
// in-view/staggered animation behavior as other animated modules.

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
?>

<section id="why-am-trust" class="content-module pt-0 pt-lg-5 why-am-trust-animated">
    <div class="container-fluid px-2">
        <div class="container-flex align-items-center">
            <div class="col-12 col-lg-4 mb-5 mb-lg-0">
                <h2 class="dark-blue-text my-0 py-0">Why A&amp;M Trust?</h2>
                <span class="blue-divider"></span>
            </div>

            <div class="col-12 col-lg-8">
				<div class="why-am-trust-grid">
					<?php foreach ($items as $i => $it) {
						$index = $i + 1;
						$class = 'text-block text-block--' . $index;
					?>
						<div class="<?php echo esc_attr($class); ?>">
							<div class="d-flex align-items-center mb-2">
								<span class="font-bold"><?php echo esc_html($it['num']); ?></span>
								<span class="bg-dark-blue ms-3 short-border"></span>
							</div>
							<h3 class="font-size-21 line-height-23 font-bold mt-0 mb-3"><?php echo esc_html($it['title']); ?></h3>
							<p class="dark-blue-text mb-0 font-size-19 line-height-23"><?php echo esc_html($it['copy']); ?></p>
						</div>
					<?php } ?>
				</div>
            </div>
        </div>
    </div>
</section>
